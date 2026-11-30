<?php

namespace App\Http\Controllers\MM;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePurchaseOrderRequest;
use App\Models\Material;
use App\Models\PurchaseOrder;
use App\Models\PurchaseRequisition;
use App\Models\Vendor;
use App\Services\PurchasingService;
use Illuminate\Http\Request;

/** ME53N (daftar PR), ME21N (buat PO, bisa dari PR), ME23N (tampilkan PO). */
class PurchaseOrderController extends Controller
{
    public function __construct(private PurchasingService $purchasing) {}

    public function requisitions()
    {
        $requisitions = PurchaseRequisition::with('material', 'productionOrder', 'creator', 'poItems.purchaseOrder')
            ->orderByRaw("status = 'OPEN' desc")->latest('id')->get();

        return view('mm.pr.index', compact('requisitions'));
    }

    public function create(Request $request)
    {
        $pr = $request->filled('pr') ? PurchaseRequisition::with('material')->find($request->query('pr')) : null;

        return view('mm.po.create', [
            'pr' => $pr,
            'vendors' => Vendor::where('code', '!=', 'VEND-04')->orderBy('code')->get(),
            'materials' => Material::with('uoms')->where('procurement_type', 'F')->orderBy('code')->get(),
            'openPrs' => PurchaseRequisition::with('material')->where('status', 'OPEN')->get(),
        ]);
    }

    public function store(StorePurchaseOrderRequest $request)
    {
        $po = $this->purchasing->createOrder($request->validated());

        return $this->done(redirect()->route('mm.po.show', $po), "Purchase Order {$po->number} dibuat.");
    }

    public function index()
    {
        return view('mm.po.index', ['orders' => PurchaseOrder::with('vendor', 'creator')->latest('id')->get()]);
    }

    public function show(PurchaseOrder $po)
    {
        $po->load('vendor', 'items.material', 'items.requisition', 'creator', 'materialDocuments.items', 'invoices');

        return view('mm.po.show', compact('po'));
    }
}
