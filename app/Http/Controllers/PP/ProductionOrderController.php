<?php

namespace App\Http\Controllers\PP;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductionOrderRequest;
use App\Models\Material;
use App\Models\PlannedOrder;
use App\Models\ProductionOrder;
use App\Services\MrpService;
use App\Services\ProductionService;
use Illuminate\Http\Request;

/** CO01 (create -> schedule -> release), CO03 (tampilkan production order). */
class ProductionOrderController extends Controller
{
    public function __construct(private ProductionService $production, private MrpService $mrp) {}

    public function create(Request $request)
    {
        $plo = $request->filled('plo') ? PlannedOrder::with('material', 'salesOrderItem.salesOrder')->find($request->query('plo')) : null;
        $material = $plo?->material ?? ($request->filled('material') ? Material::where('code', $request->query('material'))->first() : null);
        $preview = $material ? $this->mrp->explode($material, (float) ($plo?->qty ?? $request->query('qty', 1))) : [];

        return view('pp.orders.create', [
            'plo' => $plo,
            'material' => $material,
            'preview' => $preview,
            'materials' => Material::whereIn('type', ['FG', 'SC'])->where('procurement_type', 'E')->orderBy('code')->get(),
            'openPlos' => PlannedOrder::with('material')->where('status', 'OPEN')->get(),
        ]);
    }

    public function store(StoreProductionOrderRequest $request)
    {
        $data = $request->validated();
        $data['release'] = $request->input('action') === 'release';
        if (! empty($data['planned_order_id'])) {
            $order = $this->production->convertPlannedOrder(PlannedOrder::findOrFail($data['planned_order_id']), $data);
        } else {
            $order = $this->production->createManual(Material::findOrFail($data['material_id']), $data);
        }

        $msg = "Production order {$order->number} disimpan".($data['release'] ? ' dan di-release.' : ' (status CRTD).');

        return $this->done(redirect()->route('pp.prodorder.show', $order), $msg);
    }

    public function index()
    {
        return view('pp.orders.index', ['orders' => ProductionOrder::with('material', 'salesOrderItem.salesOrder', 'creator')->latest('id')->get()]);
    }

    public function show(ProductionOrder $order)
    {
        $order->load('material.bom', 'components.material', 'salesOrderItem.salesOrder.customer', 'plannedOrder',
            'requisitions.poItems.purchaseOrder', 'confirmations.creator', 'coLines.document', 'creator', 'parent');
        $available = $order->status === 'REL' ? $this->mrp->materialAvailable($order) : null;

        return view('pp.orders.show', compact('order', 'available'));
    }

    public function release(ProductionOrder $order)
    {
        $this->production->release($order);

        return $this->done(redirect()->route('pp.prodorder.show', $order), "Production order {$order->number} di-release.");
    }
}
