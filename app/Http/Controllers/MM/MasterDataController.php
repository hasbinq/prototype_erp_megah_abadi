<?php

namespace App\Http\Controllers\MM;

use App\Http\Controllers\Controller;
use App\Models\Material;
use App\Models\Vendor;
use Illuminate\Http\Request;

/** MM03 material master (view Basic Data, Sales, Purchasing, MRP, Accounting) dan XK03 vendor. */
class MasterDataController extends Controller
{
    public function materials(Request $request)
    {
        $q = trim((string) $request->query('q'));
        $materials = Material::with('storageLocation')
            ->when($q, fn ($query) => $query->where(fn ($w) => $w->where('code', 'like', "%{$q}%")->orWhere('name', 'like', "%{$q}%")))
            ->orderBy('code')->get();

        return view('mm.materials.index', compact('materials', 'q'));
    }

    public function material(Material $material)
    {
        $material->load('uoms', 'bom.items.component.uoms', 'activityRate', 'storageLocation', 'lots');

        return view('mm.materials.show', compact('material'));
    }

    public function vendors()
    {
        return view('mm.vendors', ['vendors' => Vendor::withCount('purchaseOrders')->orderBy('code')->get()]);
    }
}
