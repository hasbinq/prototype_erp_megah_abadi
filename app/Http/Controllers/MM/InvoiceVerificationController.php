<?php

namespace App\Http\Controllers\MM;

use App\Http\Controllers\Controller;
use App\Http\Requests\InvoiceReceiptRequest;
use App\Models\Invoice;
use App\Models\PurchaseOrder;
use App\Models\Setting;
use App\Services\PurchasingService;
use Illuminate\Http\Request;

/** MIRO: invoice logistik ref. PO; sistem menyarankan qty & nilai dari GR, balance harus 0. */
class InvoiceVerificationController extends Controller
{
    public function __construct(private PurchasingService $purchasing) {}

    public function create(Request $request)
    {
        $po = null;
        $proposal = null;
        if ($request->filled('po')) {
            $po = PurchaseOrder::with('vendor')->where('number', trim($request->query('po')))->first();
            if (! $po) {
                return redirect()->route('mm.miro')->with('error', 'Purchase order '.$request->query('po').' tidak ditemukan.');
            }
            $proposal = $this->purchasing->proposeInvoice($po);
        }
        $candidates = PurchaseOrder::with('vendor', 'items')->get()
            ->filter(fn ($p) => $p->items->contains(fn ($i) => $i->openInvoiceQty() > 0));

        return view('mm.miro', ['po' => $po, 'proposal' => $proposal, 'candidates' => $candidates, 'taxRate' => Setting::taxRate()]);
    }

    public function store(InvoiceReceiptRequest $request, PurchaseOrder $po)
    {
        $invoice = $this->purchasing->postInvoice($po, $request->validated());

        return $this->done(redirect()->route('mm.invoice.show', $invoice), "Dokumen invoice {$invoice->number} diposting.");
    }

    public function show(Invoice $invoice)
    {
        $invoice->load('vendor', 'purchaseOrder', 'items.material', 'fiDocument.lines.account', 'creator');

        return view('mm.invoice', compact('invoice'));
    }
}
