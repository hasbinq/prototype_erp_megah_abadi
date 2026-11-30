<?php

namespace App\Http\Controllers\MM;

use App\Http\Controllers\Controller;
use App\Http\Requests\GoodsReceiptRequest;
use App\Models\MaterialDocument;
use App\Models\PurchaseOrder;
use App\Services\PurchasingService;
use Illuminate\Http\Request;

/** MIGO: Goods Receipt (101) atas PO. MB51: daftar dokumen material. */
class GoodsReceiptController extends Controller
{
    public function __construct(private PurchasingService $purchasing) {}

    public function create(Request $request)
    {
        $po = null;
        if ($request->filled('po')) {
            $po = PurchaseOrder::with('items.material', 'vendor')->where('number', trim($request->query('po')))->first();
            if (! $po) {
                return redirect()->route('mm.migo')->with('error', 'Purchase order '.$request->query('po').' tidak ditemukan.');
            }
        }
        $openPos = PurchaseOrder::with('vendor')->whereIn('status', ['OPEN', 'PARTIAL'])->latest('id')->get();

        return view('mm.migo', compact('po', 'openPos'));
    }

    public function store(GoodsReceiptRequest $request, PurchaseOrder $po)
    {
        $doc = $this->purchasing->postGoodsReceipt($po, $request->validated('items'));
        $lots = $doc->items()->pluck('lot_number')->implode(', ');

        return $this->done(redirect()->route('mm.matdoc.show', $doc),
            "Material document {$doc->number} diposting. Lot dibuat: {$lots}.");
    }

    public function index()
    {
        return view('mm.matdoc.index', ['docs' => MaterialDocument::with('items.material', 'creator', 'fiDocument')->latest('id')->get()]);
    }

    public function show(MaterialDocument $doc)
    {
        $doc->load('items.material', 'creator', 'fiDocument');

        return view('mm.matdoc.show', compact('doc'));
    }
}
