<?php

namespace App\Http\Controllers\MM;

use App\Http\Controllers\Controller;
use App\Models\Material;
use App\Models\StockLot;
use App\Models\StorageLocation;
use Illuminate\Http\Request;

/** MMBE: stok per material, gudang, dan lot (satu sumber untuk gudang dan marketing). */
class StockController extends Controller
{
    public function index(Request $request)
    {
        $sloc = $request->query('sloc');
        $scan = trim((string) $request->query('scan'));
        $materials = Material::with(['lots' => fn ($q) => $q->where('qty', '>', 0)->orderBy('id'), 'lots.productionOrder', 'lots.purchaseOrder'])
            ->when($sloc, fn ($q) => $q->where('storage_location', $sloc))
            ->when($scan, fn ($q) => $q->where(fn ($w) => $w->where('code', $scan)
                ->orWhereHas('lots', fn ($l) => $l->where('lot_number', $scan))))
            ->orderBy('code')->get();

        return view('mm.stock', [
            'materials' => $materials,
            'slocs' => StorageLocation::orderBy('code')->get(),
            'sloc' => $sloc,
            'scan' => $scan,
        ]);
    }

    /** Label lot dengan barcode (Code128) untuk dicetak dan dipindai saat pengeluaran. */
    public function label(StockLot $lot)
    {
        $lot->load('material', 'productionOrder', 'purchaseOrder.vendor');

        return view('mm.label', compact('lot'));
    }
}
