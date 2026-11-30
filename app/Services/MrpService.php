<?php

namespace App\Services;

use App\Models\Material;
use App\Models\PlannedOrder;
use App\Models\ProductionOrder;
use App\Models\ProductionOrderComponent;
use App\Models\PurchaseOrderItem;
use App\Models\PurchaseRequisition;
use App\Models\SalesOrder;
use App\Models\SalesOrderItem;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

/**
 * Perencanaan kebutuhan (MRP) dan cek ketersediaan.
 * Dipakai oleh integrasi I1 (SD -> PP) dan I2 (PP -> MM).
 */
class MrpService
{
    /**
     * Stok FG yang masih bisa dijanjikan:
     * stok unrestricted - qty yang sudah dikonfirmasi ke SO lain tetapi belum dikirim.
     */
    public function availableToPromise(Material $material, ?int $exceptSoItemId = null): float
    {
        $committed = SalesOrderItem::where('material_id', $material->id)
            ->when($exceptSoItemId, fn ($q) => $q->where('id', '!=', $exceptSoItemId))
            ->get()
            ->sum(fn ($i) => max(0, $i->confirmed_qty - $i->delivered_qty));

        return round(max(0, $material->stockQty() - $committed), 3);
    }

    /**
     * Stok komponen yang belum direservasi production order lain yang sudah release.
     */
    public function availableComponent(Material $material, ?int $exceptOrderId = null): float
    {
        $reserved = ProductionOrderComponent::where('material_id', $material->id)
            ->whereHas('productionOrder', fn ($q) => $q->where('status', 'REL'))
            ->when($exceptOrderId, fn ($q) => $q->where('production_order_id', '!=', $exceptOrderId))
            ->get()
            ->sum(fn ($c) => max(0, $c->required_qty - $c->withdrawn_qty));

        return round($material->stockQty() - $reserved, 3);
    }

    /** Penerimaan yang sudah direncanakan (PR terbuka + PO belum diterima) untuk satu material. */
    public function openProcurement(Material $material): float
    {
        $pr = PurchaseRequisition::where('material_id', $material->id)->where('status', 'OPEN')->sum('qty');
        $po = PurchaseOrderItem::where('material_id', $material->id)->get()->sum(fn ($i) => max(0, $i->qty - $i->received_qty));

        return round($pr + $po, 3);
    }

    /**
     * I1 - SD -> PP: cek ketersediaan setiap item SO. Kekurangan menjadi requirement
     * dan langsung direncanakan sebagai planned order (MD04).
     */
    public function planForSalesOrder(SalesOrder $so): array
    {
        $planned = [];
        foreach ($so->items as $item) {
            $material = $item->material;
            $atp = $this->availableToPromise($material, $item->id);
            $confirmed = round(min($item->qty, $atp), 3);
            $shortage = round($item->qty - $confirmed, 3);
            $item->update(['confirmed_qty' => $confirmed, 'requirement_qty' => $shortage]);

            if ($shortage > 0 && $material->procurement_type === 'E') {
                $finish = Carbon::parse($so->req_delivery_date)->subDay();
                $start = (clone $finish)->subDays(max(1, $material->production_days));
                if ($start->lt(today())) {
                    $start = today();
                    $finish = today()->addDays(max(1, $material->production_days));
                }
                $plo = PlannedOrder::create([
                    'number' => NumberRangeFactory::next('PLO'),
                    'material_id' => $material->id,
                    'qty' => $shortage,
                    'uom' => $material->base_uom,
                    'start_date' => $start,
                    'finish_date' => $finish,
                    'sales_order_item_id' => $item->id,
                    'status' => 'OPEN',
                    'created_by' => Auth::id(),
                ]);
                DocumentFlowService::link($so, $plo, 'Kebutuhan SO -> planned order');
                $planned[] = $plo;
            }
        }

        return $planned;
    }

    /** Pecah BOM menjadi daftar komponen untuk qty order tertentu. */
    public function explode(Material $material, float $orderQty): array
    {
        $bom = $material->bom()->with('items.component')->first();
        if (! $bom) {
            return [];
        }
        $result = [];
        foreach ($bom->items as $item) {
            $result[] = [
                'material' => $item->component,
                'qty' => round($item->qty * $orderQty / $bom->base_qty, 3),
                'uom' => $item->uom,
                'formula' => $item->formula,
            ];
        }

        return $result;
    }

    /**
     * I2 - PP -> MM: komponen yang kurang menjadi purchase requisition (barang beli)
     * atau production order turunan (semi komponen produksi sendiri, mis. rantai SC-2001).
     */
    public function coverComponentShortage(ProductionOrder $order): array
    {
        $created = [];
        foreach ($order->components()->with('material')->get() as $comp) {
            $material = $comp->material;
            $open = round($comp->required_qty - $comp->withdrawn_qty, 3);
            $available = $this->availableComponent($material, $order->id);
            $incoming = $material->procurement_type === 'F'
                ? $this->openProcurement($material)
                : ProductionOrder::where('material_id', $material->id)->whereIn('status', ['CRTD', 'REL'])->sum('qty');
            $shortage = round($open - max(0, $available) - $incoming, 3);
            if ($shortage <= 0) {
                continue;
            }

            if ($material->procurement_type === 'F') {
                $pr = PurchaseRequisition::create([
                    'number' => NumberRangeFactory::next('PR'),
                    'material_id' => $material->id,
                    'qty' => $shortage,
                    'uom' => $material->base_uom,
                    'delivery_date' => Carbon::parse($order->start_date)->subDay()->max(today()->addDays($material->planned_delivery_days)),
                    'purchasing_group' => $material->purchasing_group ?? 'B01',
                    'production_order_id' => $order->id,
                    'status' => 'OPEN',
                    'created_by' => Auth::id(),
                ]);
                DocumentFlowService::link($order, $pr, 'Kekurangan komponen -> PR');
                $created[] = "Purchase Requisition {$pr->number} ({$material->code} ".qty($shortage)." {$material->base_uom})";
            } else {
                $child = app(ProductionService::class)->create($material, $shortage,
                    today(), today()->addDays(max(1, $material->production_days)), null, $order);
                $created[] = "Production Order turunan {$child->number} ({$material->code} ".qty($shortage)." {$material->base_uom})";
            }
        }

        return $created;
    }

    public function materialAvailable(ProductionOrder $order): bool
    {
        foreach ($order->components()->with('material')->get() as $comp) {
            if ($comp->material->stockQty() + 0.0005 < round($comp->required_qty - $comp->withdrawn_qty, 3)) {
                return false;
            }
        }

        return true;
    }

    /**
     * MD04: Stock/Requirements List satu material (stok, kebutuhan, penerimaan, saldo proyeksi).
     */
    public function stockRequirementsList(Material $material): array
    {
        $rows = [];
        $stock = $material->stockQty();

        foreach (SalesOrderItem::with('salesOrder.customer')->where('material_id', $material->id)->get() as $i) {
            $open = round($i->qty - $i->delivered_qty, 3);
            if ($open > 0) {
                $rows[] = ['date' => $i->salesOrder->req_delivery_date, 'element' => 'CusOrd', 'data' => $i->salesOrder->number.'/'.$i->item_no.' '.$i->salesOrder->customer->code,
                    'qty' => -$open, 'url' => route('sd.so.show', $i->sales_order_id)];
            }
        }
        foreach (ProductionOrderComponent::with('productionOrder')->where('material_id', $material->id)->get() as $c) {
            $open = round($c->required_qty - $c->withdrawn_qty, 3);
            if ($open > 0 && in_array($c->productionOrder->status, ['CRTD', 'REL'])) {
                $rows[] = ['date' => $c->productionOrder->start_date, 'element' => 'OrdRes', 'data' => $c->productionOrder->number,
                    'qty' => -$open, 'url' => route('pp.prodorder.show', $c->production_order_id)];
            }
        }
        foreach (PlannedOrder::where('material_id', $material->id)->where('status', 'OPEN')->get() as $p) {
            $rows[] = ['date' => $p->finish_date, 'element' => 'PldOrd', 'data' => $p->number, 'qty' => $p->qty, 'plo' => $p];
        }
        foreach (ProductionOrder::where('material_id', $material->id)->whereIn('status', ['CRTD', 'REL'])->get() as $o) {
            $rows[] = ['date' => $o->finish_date, 'element' => 'PrdOrd', 'data' => $o->number.' ('.$o->status.')',
                'qty' => round($o->qty - $o->confirmed_qty, 3), 'url' => route('pp.prodorder.show', $o)];
        }
        foreach (PurchaseRequisition::where('material_id', $material->id)->where('status', 'OPEN')->get() as $r) {
            $rows[] = ['date' => $r->delivery_date, 'element' => 'PurRqs', 'data' => $r->number, 'qty' => $r->qty, 'url' => route('mm.pr.index')];
        }
        foreach (PurchaseOrderItem::with('purchaseOrder')->where('material_id', $material->id)->get() as $pi) {
            $open = round($pi->qty - $pi->received_qty, 3);
            if ($open > 0) {
                $rows[] = ['date' => $pi->delivery_date, 'element' => 'POitem', 'data' => $pi->purchaseOrder->number.'/'.$pi->item_no,
                    'qty' => $open, 'url' => route('mm.po.show', $pi->purchase_order_id)];
            }
        }

        usort($rows, fn ($a, $b) => strcmp((string) $a['date'], (string) $b['date']) ?: ($a['qty'] <=> $b['qty']));
        $balance = $stock;
        foreach ($rows as &$row) {
            $balance = round($balance + $row['qty'], 3);
            $row['balance'] = $balance;
        }

        return ['stock' => $stock, 'safety' => $material->safety_stock, 'rows' => $rows, 'final' => $balance];
    }

    /**
     * MD01 sederhana untuk satu material: kalau saldo proyeksi di bawah safety stock,
     * buat planned order (produksi sendiri) atau PR (beli).
     */
    public function runMrp(Material $material): ?string
    {
        $list = $this->stockRequirementsList($material);
        $net = round($material->safety_stock - $list['final'], 3);
        if ($net <= 0) {
            return null;
        }
        if ($material->procurement_type === 'E') {
            $plo = PlannedOrder::create([
                'number' => NumberRangeFactory::next('PLO'), 'material_id' => $material->id, 'qty' => $net,
                'uom' => $material->base_uom, 'start_date' => today(),
                'finish_date' => today()->addDays(max(1, $material->production_days)), 'status' => 'OPEN',
                'created_by' => Auth::id(),
            ]);

            return "Planned Order {$plo->number} (".qty($net)." {$material->base_uom})";
        }
        $pr = PurchaseRequisition::create([
            'number' => NumberRangeFactory::next('PR'), 'material_id' => $material->id, 'qty' => $net,
            'uom' => $material->base_uom, 'delivery_date' => today()->addDays($material->planned_delivery_days),
            'purchasing_group' => $material->purchasing_group ?? 'B01', 'status' => 'OPEN', 'created_by' => Auth::id(),
        ]);

        return "Purchase Requisition {$pr->number} (".qty($net)." {$material->base_uom})";
    }
}
