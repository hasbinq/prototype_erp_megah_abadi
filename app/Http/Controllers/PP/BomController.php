<?php

namespace App\Http\Controllers\PP;

use App\Http\Controllers\Controller;
use App\Models\Bom;

/** CS03: BOM dengan rumus kadar dan susut, plus berat FG hasil hitung dari komposisi. */
class BomController extends Controller
{
    public function index()
    {
        $boms = Bom::with('material', 'items.component.uoms')->get()->sortBy(fn ($b) => $b->material->code);

        return view('pp.bom', compact('boms'));
    }
}
