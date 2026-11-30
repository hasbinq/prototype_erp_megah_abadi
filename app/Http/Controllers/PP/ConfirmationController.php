<?php

namespace App\Http\Controllers\PP;

use App\Http\Controllers\Controller;
use App\Http\Requests\ConfirmationRequest;
use App\Models\ProductionOrder;
use App\Services\MrpService;
use App\Services\ProductionService;
use Illuminate\Http\Request;

/** CO15: QC (kadar, berat, visual) lalu final confirmation production order. */
class ConfirmationController extends Controller
{
    public function __construct(private ProductionService $production, private MrpService $mrp) {}

    public function create(Request $request)
    {
        $order = null;
        if ($request->filled('order')) {
            $order = ProductionOrder::with('material.bom.items.component.uoms', 'components.material')->where('number', strtoupper(trim($request->query('order'))))->first();
            if (! $order) {
                return redirect()->route('pp.co15')->with('error', 'Production order '.$request->query('order').' tidak ditemukan.');
            }
        }
        $released = ProductionOrder::with('material')->where('status', 'REL')->get()
            ->each(fn ($o) => $o->available = $this->mrp->materialAvailable($o));

        return view('pp.co15', [
            'order' => $order,
            'released' => $released,
            'available' => $order ? $this->mrp->materialAvailable($order) : null,
        ]);
    }

    public function store(ConfirmationRequest $request, ProductionOrder $order)
    {
        $cnf = $this->production->confirm($order, $request->validated());
        $order->refresh();

        return $this->done(redirect()->route('pp.prodorder.show', $order),
            "Konfirmasi {$cnf->number} untuk production order {$order->number} disimpan. FG masuk dengan lot {$order->lot_number}.");
    }
}
