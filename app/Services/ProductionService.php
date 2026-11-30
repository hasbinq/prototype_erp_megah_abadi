<?php

namespace App\Services;

use App\Events\ProductionOrderConfirmed;
use App\Events\ProductionOrderReleased;
use App\Exceptions\ErpException;
use App\Models\Confirmation;
use App\Models\Material;
use App\Models\PlannedOrder;
use App\Models\ProductionOrder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Production Planning: CO01 (create -> schedule -> release) dan CO15 (final confirmation + QC).
 */
class ProductionService
{
    public function __construct(
        private InventoryService $inventory,
        private MrpService $mrp,
    ) {}

    /** Membuat production order (status CRTD) dan menyalin komponen BOM. */
    public function create(Material $material, float $qty, $start, $finish, ?PlannedOrder $plo = null, ?ProductionOrder $parent = null): ProductionOrder
    {
        if (! $material->bom) {
            throw new ErpException("Material {$material->code} belum punya BOM (CS03).");
        }
        $order = ProductionOrder::create([
            'number' => NumberRangeFactory::next('PRD'),
            'material_id' => $material->id,
            'qty' => round($qty, 3),
            'uom' => $material->base_uom,
            'start_date' => $start,
            'finish_date' => $finish,
            'planned_order_id' => $plo?->id,
            'sales_order_item_id' => $plo?->sales_order_item_id,
            'parent_production_order_id' => $parent?->id,
            'cost_center' => 'CC-PROD',
            'status' => 'CRTD',
            'created_by' => Auth::id(),
        ]);

        foreach ($this->mrp->explode($material, $qty) as $i => $c) {
            $order->components()->create([
                'item_no' => ($i + 1) * 10,
                'material_id' => $c['material']->id,
                'required_qty' => $c['qty'],
                'uom' => $c['uom'],
                'storage_location' => $c['material']->storage_location,
                'formula' => $c['formula'],
            ]);
        }

        if ($plo) {
            $plo->update(['status' => 'CONVERTED']);
            DocumentFlowService::link($plo, $order, 'Planned order -> production order');
        }
        if ($parent) {
            DocumentFlowService::link($parent, $order, 'Semi komponen kurang -> production order turunan');
        }

        return $order;
    }

    /** CO01 dari planned order (MD04 "Konversi ke production order"). */
    public function convertPlannedOrder(PlannedOrder $plo, array $data): ProductionOrder
    {
        return DB::transaction(function () use ($plo, $data) {
            $plo = PlannedOrder::lockForUpdate()->findOrFail($plo->id);
            if ($plo->status !== 'OPEN') {
                throw new ErpException("Planned order {$plo->number} sudah dikonversi.");
            }
            $order = $this->create($plo->material, $data['qty'] ?? $plo->qty, $data['start_date'], $data['finish_date'], $plo);
            if (! empty($data['release'])) {
                $this->doRelease($order);
            }

            return $order;
        });
    }

    public function createManual(Material $material, array $data): ProductionOrder
    {
        return DB::transaction(function () use ($material, $data) {
            $order = $this->create($material, $data['qty'], $data['start_date'], $data['finish_date']);
            if (! empty($data['release'])) {
                $this->doRelease($order);
            }

            return $order;
        });
    }

    public function release(ProductionOrder $order): ProductionOrder
    {
        return DB::transaction(fn () => $this->doRelease(ProductionOrder::lockForUpdate()->findOrFail($order->id)));
    }

    private function doRelease(ProductionOrder $order): ProductionOrder
    {
        if ($order->status !== 'CRTD') {
            throw new ErpException("Production order {$order->number} sudah berstatus {$order->status}.");
        }
        $order->update(['status' => 'REL', 'released_at' => now()]);
        // I2: release -> reservasi komponen dan cek kekurangan (listener membuat PR)
        event(new ProductionOrderReleased($order));

        return $order;
    }

    /**
     * CO15 final confirmation: QC (kadar, berat, visual) -> GI 261 komponen -> GR 101 FG/SC dengan lot.
     * Jurnal FI dan CO dibuat oleh listener ProductionOrderConfirmed (I2).
     */
    public function confirm(ProductionOrder $order, array $data): Confirmation
    {
        return DB::transaction(function () use ($order, $data) {
            $order = ProductionOrder::lockForUpdate()->findOrFail($order->id);
            if ($order->status !== 'REL') {
                throw new ErpException("Production order {$order->number} harus berstatus REL sebelum dikonfirmasi (status sekarang {$order->status}).");
            }
            if (empty($data['qc_purity_ok']) || empty($data['qc_weight_ok']) || empty($data['qc_visual_ok'])) {
                throw new ErpException('QC belum lolos: kadar, berat, dan visual harus dicentang sebelum final confirmation.');
            }
            if (! $this->mrp->materialAvailable($order)) {
                throw new ErpException("Komponen production order {$order->number} belum tersedia. Cek MD04 / PR yang masih terbuka.");
            }

            $yield = round((float) $data['yield_qty'], 3);
            $confirmation = Confirmation::create([
                'number' => NumberRangeFactory::next('CNF'),
                'production_order_id' => $order->id,
                'yield_qty' => $yield,
                'final' => true,
                'qc_purity_ok' => true,
                'qc_weight_ok' => true,
                'qc_visual_ok' => true,
                'qc_avg_weight' => $data['qc_avg_weight'] ?? null,
                'qc_note' => $data['qc_note'] ?? null,
                'created_by' => Auth::id(),
            ]);

            // GI 261: komponen keluar dari gudang 0001/0002 sesuai kebutuhan aktual
            $gi = $this->inventory->createDocument('261', 'PRODUCTION_ORDER', $order->id, 'GI untuk '.$order->number);
            $materialCost = 0.0;
            foreach ($order->components()->with('material')->get() as $comp) {
                $issueQty = round($comp->required_qty - $comp->withdrawn_qty, 3);
                if ($issueQty <= 0) {
                    continue;
                }
                $materialCost += $this->inventory->issue($gi, $comp->material, $issueQty, null, $comp->storage_location);
                $comp->update(['withdrawn_qty' => $comp->required_qty]);
            }
            $materialCost = round($materialCost, 2);

            // ongkos produksi (activity rate CC-PROD)
            $rate = $order->material->activityRate?->rate ?? 0;
            $activityCost = round($rate * $yield, 2);

            // GR 101: FG masuk gudang 0003 dengan lot baru yang menyimpan nomor SPK
            $gr = $this->inventory->createDocument('101', 'PRODUCTION_ORDER', $order->id, 'GR dari '.$order->number);
            $bomWeight = $order->material->bom?->computedWeight();
            $avgWeight = (float) ($data['qc_avg_weight'] ?? 0) ?: $bomWeight;
            $weight = $order->material->base_uom === 'pcs' && $avgWeight ? round($avgWeight * $yield, 3) : null;
            $lot = $this->inventory->receive($gr, $order->material, $yield, $materialCost + $activityCost, [
                'production_order_id' => $order->id,
                'weight_gram' => $weight,
            ]);

            $order->update([
                'status' => 'TECO',
                'confirmed_qty' => $yield,
                'material_cost' => $materialCost,
                'activity_cost' => $activityCost,
                'lot_number' => $lot->lot_number,
                'confirmed_at' => now(),
            ]);
            $confirmation->update(['gi_material_document_id' => $gi->id, 'gr_material_document_id' => $gr->id]);

            DocumentFlowService::link($order, $gi, 'GI 261 komponen');
            DocumentFlowService::link($order, $gr, 'GR 101 hasil produksi');

            event(new ProductionOrderConfirmed($order->fresh(), $gi, $gr));

            return $confirmation;
        });
    }
}
