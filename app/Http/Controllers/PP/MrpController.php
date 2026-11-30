<?php

namespace App\Http\Controllers\PP;

use App\Http\Controllers\Controller;
use App\Models\Material;
use App\Services\MrpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** MD04: Stock/Requirements List, dan MD01 sederhana per material. */
class MrpController extends Controller
{
    public function __construct(private MrpService $mrp) {}

    public function md04(Request $request)
    {
        $materials = Material::orderBy('code')->get();
        $material = $request->filled('material')
            ? Material::where('code', strtoupper(trim($request->query('material'))))->first()
            : $materials->firstWhere('code', 'FG-3001');
        if (! $material) {
            return redirect()->route('pp.md04')->with('error', 'Material '.$request->query('material').' tidak ditemukan.');
        }
        $list = $this->mrp->stockRequirementsList($material);

        return view('pp.md04', compact('materials', 'material', 'list'));
    }

    public function run(Material $material)
    {
        $result = DB::transaction(fn () => $this->mrp->runMrp($material));

        return back()->with('success', $result
            ? "MRP {$material->code} selesai: {$result} dibuat."
            : "MRP {$material->code} selesai: tidak ada kebutuhan bersih.");
    }
}
