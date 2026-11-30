<?php

namespace App\Services;

use App\Exceptions\ErpException;
use App\Models\Material;
use App\Models\MaterialDocument;
use App\Models\StockLot;
use Illuminate\Support\Facades\Auth;

/**
 * Pergerakan stok per gudang dan per lot, plus penilaian moving average (price control V).
 * Stok gudang dan stok yang dilihat marketing membaca tabel stock_lots yang sama.
 */
class InventoryService
{
    public function createDocument(string $movement, ?string $refType, ?int $refId, ?string $text = null): MaterialDocument
    {
        return MaterialDocument::create([
            'number' => NumberRangeFactory::next('MATDOC'),
            'fiscal_year' => (int) now()->format('Y'),
            'movement_type' => $movement,
            'posting_date' => now()->toDateString(),
            'ref_type' => $refType,
            'ref_id' => $refId,
            'header_text' => $text,
            'created_by' => Auth::id(),
        ]);
    }

    /**
     * Penerimaan barang (101 / 561): membuat lot baru otomatis dan memperbarui harga rata-rata.
     */
    public function receive(MaterialDocument $doc, Material $material, float $qty, float $value, array $extra = []): StockLot
    {
        if ($qty <= 0) {
            throw new ErpException('Jumlah penerimaan harus lebih dari nol.');
        }
        $material = Material::lockForUpdate()->find($material->id);
        $lotNumber = NumberRangeFactory::lot($material);
        $sloc = $extra['storage_location'] ?? $material->storage_location;

        $lot = StockLot::create([
            'material_id' => $material->id,
            'storage_location' => $sloc,
            'lot_number' => $lotNumber,
            'qty' => round($qty, 3),
            'initial_qty' => round($qty, 3),
            'material_document_id' => $doc->id,
            'production_order_id' => $extra['production_order_id'] ?? null,
            'purchase_order_id' => $extra['purchase_order_id'] ?? null,
            'weight_gram' => $extra['weight_gram'] ?? null,
        ]);

        $doc->items()->create([
            'item_no' => $doc->items()->count() + 1,
            'material_id' => $material->id,
            'movement_type' => $doc->movement_type,
            'qty' => round($qty, 3),
            'uom' => $material->base_uom,
            'storage_location' => $sloc,
            'lot_number' => $lotNumber,
            'amount' => round($value, 2),
            'purchase_order_item_id' => $extra['purchase_order_item_id'] ?? null,
        ]);

        $material->valuated_qty = round($material->valuated_qty + $qty, 3);
        $material->valuated_value = round($material->valuated_value + $value, 2);
        if ($material->valuated_qty > 0) {
            $material->moving_price = round($material->valuated_value / $material->valuated_qty, 2);
        }
        $material->save();

        return $lot;
    }

    /**
     * Pengeluaran barang (261 / 601). Lot dipilih FIFO, atau lot tertentu (hasil scan barcode).
     * Mengembalikan nilai pengeluaran (qty x harga rata-rata).
     */
    public function issue(MaterialDocument $doc, Material $material, float $qty, ?string $lotNumber = null, ?string $sloc = null): float
    {
        $material = Material::lockForUpdate()->find($material->id);
        $sloc ??= $material->storage_location;
        $query = StockLot::where('material_id', $material->id)->where('storage_location', $sloc)
            ->where('qty', '>', 0)->orderBy('id')->lockForUpdate();
        if ($lotNumber) {
            $query->where('lot_number', $lotNumber);
        }
        $lots = $query->get();
        $available = round($lots->sum('qty'), 3);
        if ($available + 0.0005 < $qty) {
            throw new ErpException(sprintf(
                'Stok tidak cukup: %s di gudang %s%s tersedia %s %s, dibutuhkan %s %s.',
                $material->code, $sloc, $lotNumber ? " lot {$lotNumber}" : '',
                qty($available), $material->base_uom, qty($qty), $material->base_uom
            ));
        }

        // nilai pengeluaran pada harga rata-rata; kalau stok habis, ambil sisa nilai supaya tidak ada selisih pembulatan
        $isAll = abs($material->valuated_qty - $qty) < 0.0005;
        $totalValue = $isAll ? $material->valuated_value : round($qty * $material->moving_price, 2);

        $remaining = round($qty, 3);
        $allocated = 0.0;
        foreach ($lots as $lot) {
            if ($remaining <= 0) {
                break;
            }
            $take = round(min($lot->qty, $remaining), 3);
            $lot->qty = round($lot->qty - $take, 3);
            $lot->save();
            $remaining = round($remaining - $take, 3);
            $amount = $remaining <= 0 ? round($totalValue - $allocated, 2) : round($take * $material->moving_price, 2);
            $allocated += $amount;

            $doc->items()->create([
                'item_no' => $doc->items()->count() + 1,
                'material_id' => $material->id,
                'movement_type' => $doc->movement_type,
                'qty' => $take,
                'uom' => $material->base_uom,
                'storage_location' => $sloc,
                'lot_number' => $lot->lot_number,
                'amount' => $amount,
            ]);
        }

        $material->valuated_qty = round($material->valuated_qty - $qty, 3);
        $material->valuated_value = round($material->valuated_value - $totalValue, 2);
        $material->save();

        return round($totalValue, 2);
    }

    /** Lot FIFO yang akan dipakai untuk qty tertentu (dipakai saat membuat delivery). */
    public function pickLots(Material $material, float $qty, ?string $sloc = null): array
    {
        $sloc ??= $material->storage_location;
        $picks = [];
        $remaining = $qty;
        foreach (StockLot::where('material_id', $material->id)->where('storage_location', $sloc)
            ->where('qty', '>', 0)->orderBy('id')->get() as $lot) {
            if ($remaining <= 0) {
                break;
            }
            $take = round(min($lot->qty, $remaining), 3);
            $picks[] = ['lot_number' => $lot->lot_number, 'qty' => $take];
            $remaining = round($remaining - $take, 3);
        }

        return $picks;
    }
}
