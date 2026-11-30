<?php

namespace App\Http\Controllers\SD;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSalesOrderRequest;
use App\Models\Customer;
use App\Models\Material;
use App\Models\SalesOrder;
use App\Models\Setting;
use App\Services\MrpService;
use App\Services\SalesService;

/** VA01 buat sales order, VA03 tampilkan, XD03 customer. */
class SalesOrderController extends Controller
{
    public function __construct(private SalesService $sales, private MrpService $mrp) {}

    public function customers()
    {
        return view('sd.customers', ['customers' => Customer::withCount('salesOrders')->orderBy('code')->get()]);
    }

    public function create()
    {
        $materials = Material::where('type', 'FG')->orderBy('code')->get()
            ->each(fn ($m) => $m->atp = $this->mrp->availableToPromise($m));

        return view('sd.so.create', [
            'customers' => Customer::orderBy('code')->get(),
            'materials' => $materials,
            'taxRate' => Setting::taxRate(),
        ]);
    }

    public function store(StoreSalesOrderRequest $request)
    {
        $so = $this->sales->createOrder($request->validated());

        return $this->done(redirect()->route('sd.so.show', $so), "Standard Order {$so->number} disimpan.");
    }

    public function index()
    {
        return view('sd.so.index', ['orders' => SalesOrder::with('customer', 'creator')->latest('id')->get()]);
    }

    public function show(SalesOrder $so)
    {
        $so->load('customer', 'items.material', 'items.plannedOrders', 'items.productionOrders', 'deliveries.items', 'billings', 'creator');

        return view('sd.so.show', compact('so'));
    }
}
