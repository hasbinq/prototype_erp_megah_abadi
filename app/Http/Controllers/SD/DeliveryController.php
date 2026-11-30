<?php

namespace App\Http\Controllers\SD;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDeliveryRequest;
use App\Models\Delivery;
use App\Models\SalesOrder;
use App\Services\SalesService;
use Illuminate\Http\Request;

/** VL01N buat outbound delivery, VL02N post goods issue. */
class DeliveryController extends Controller
{
    public function __construct(private SalesService $sales) {}

    public function create(Request $request)
    {
        $so = null;
        if ($request->filled('so')) {
            $so = SalesOrder::with('items.material.lots', 'customer')->where('number', trim($request->query('so')))->first();
            if (! $so) {
                return redirect()->route('sd.delivery.create')->with('error', 'Sales order '.$request->query('so').' tidak ditemukan.');
            }
        }
        $openSos = SalesOrder::with('customer', 'items')->whereNotIn('status', ['DELIVERED', 'BILLED', 'COMPLETED'])->latest('id')->get();

        return view('sd.delivery.create', compact('so', 'openSos'));
    }

    public function store(StoreDeliveryRequest $request, SalesOrder $so)
    {
        $delivery = $this->sales->createDelivery($so, $request->validated());

        return $this->done(redirect()->route('sd.delivery.show', $delivery), "Outbound Delivery {$delivery->number} disimpan.");
    }

    public function index()
    {
        return view('sd.delivery.index', ['deliveries' => Delivery::with('salesOrder.customer', 'items', 'creator')->latest('id')->get()]);
    }

    public function show(Delivery $delivery)
    {
        $delivery->load('salesOrder.customer', 'items.material', 'goodsIssue.fiDocument', 'billing', 'creator');

        return view('sd.delivery.show', compact('delivery'));
    }

    public function pgi(Delivery $delivery)
    {
        $delivery = $this->sales->postGoodsIssue($delivery);

        return $this->done(redirect()->route('sd.delivery.show', $delivery),
            "Outbound Delivery {$delivery->number} disimpan, goods issue {$delivery->goodsIssue->number} diposting.");
    }
}
