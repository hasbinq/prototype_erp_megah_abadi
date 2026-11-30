<?php

namespace App\Http\Controllers\FI;

use App\Http\Controllers\Controller;
use App\Http\Requests\PaymentRequest;
use App\Models\Customer;
use App\Models\FiDocumentLine;
use App\Models\Vendor;
use App\Services\FinanceService;
use Illuminate\Http\Request;

/** FBL1N / FBL5N (open & cleared item), F-53 bayar vendor, F-28 terima pembayaran customer. */
class OpenItemController extends Controller
{
    public function __construct(private FinanceService $finance) {}

    public function vendors(Request $request)
    {
        return view('fi.open-items', $this->items('VENDOR', $request) + ['partners' => Vendor::orderBy('code')->get()]);
    }

    public function customers(Request $request)
    {
        return view('fi.open-items', $this->items('CUSTOMER', $request) + ['partners' => Customer::orderBy('code')->get()]);
    }

    public function payVendorForm(Request $request)
    {
        return view('fi.payment', $this->items('VENDOR', $request, true) + ['partners' => Vendor::orderBy('code')->get()]);
    }

    public function receiveForm(Request $request)
    {
        return view('fi.payment', $this->items('CUSTOMER', $request, true) + ['partners' => Customer::orderBy('code')->get()]);
    }

    public function payVendor(PaymentRequest $request)
    {
        $payment = $this->finance->pay('VENDOR', $request->validated('lines'), $request->validated('posting_date'));

        return $this->done(redirect()->route('fi.documents.show', $payment->fi_document_id),
            "Dokumen {$payment->fiDocument->number} diposting di company code 1000. Open item vendor sudah di-clearing.");
    }

    public function receive(PaymentRequest $request)
    {
        $payment = $this->finance->pay('CUSTOMER', $request->validated('lines'), $request->validated('posting_date'));

        return $this->done(redirect()->route('fi.documents.show', $payment->fi_document_id),
            "Dokumen {$payment->fiDocument->number} diposting di company code 1000. Open item customer sudah di-clearing.");
    }

    private function items(string $type, Request $request, bool $openOnly = false): array
    {
        $col = $type === 'VENDOR' ? 'vendor_id' : 'customer_id';
        $recon = $type === 'VENDOR' ? '160000' : '140000';
        $partner = $request->query('partner');
        $status = $openOnly ? 'open' : $request->query('status', 'all');

        $lines = FiDocumentLine::with('document', 'vendor', 'customer', 'clearingDocument')
            ->where('gl_account', $recon)->where('is_open_item', true)
            ->when($partner, fn ($q) => $q->where($col, $partner))
            ->when($status === 'open', fn ($q) => $q->whereNull('clearing_document_id'))
            ->when($status === 'cleared', fn ($q) => $q->whereNotNull('clearing_document_id'))
            ->orderBy('id')->get();

        return compact('type', 'lines', 'partner', 'status');
    }
}
