<?php

namespace App\Http\Controllers\SD;

use App\Http\Controllers\Controller;
use App\Models\Billing;
use App\Models\Delivery;
use App\Services\SalesService;
use Illuminate\Http\Request;

/** VF01 buat billing ref. delivery, VF03 tampilkan billing. */
class BillingController extends Controller
{
    public function __construct(private SalesService $sales) {}

    public function create(Request $request)
    {
        $candidates = Delivery::with('salesOrder.customer', 'items.material', 'items.salesOrderItem')->where('status', 'PGI')->latest('id')->get();

        return view('sd.billing.create', ['candidates' => $candidates, 'selected' => $request->query('delivery')]);
    }

    public function store(Delivery $delivery)
    {
        $billing = $this->sales->createBilling($delivery);

        return $this->done(redirect()->route('sd.billing.show', $billing), "Dokumen billing {$billing->number} disimpan.");
    }

    public function index()
    {
        return view('sd.billing.index', ['billings' => Billing::with('customer', 'salesOrder', 'delivery', 'creator', 'fiDocument')->latest('id')->get()]);
    }

    public function show(Billing $billing)
    {
        $billing->load('customer', 'salesOrder', 'delivery', 'items.material', 'fiDocument.lines.account', 'creator');

        return view('sd.billing.show', compact('billing'));
    }
}
