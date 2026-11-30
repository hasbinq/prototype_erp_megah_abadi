<?php

namespace App\Http\Controllers\FI;

use App\Http\Controllers\Controller;
use App\Http\Requests\VendorInvoiceRequest;
use App\Models\CostCenter;
use App\Models\GlAccount;
use App\Models\Setting;
use App\Models\Vendor;
use App\Services\FinanceService;

/** FB60: invoice vendor non-stok (mis. ATK), wajib cost center. */
class VendorInvoiceController extends Controller
{
    public function __construct(private FinanceService $finance) {}

    public function create()
    {
        return view('fi.fb60', [
            'vendors' => Vendor::orderBy('code')->get(),
            'costCenters' => CostCenter::orderBy('code')->get(),
            'accounts' => GlAccount::where('number', '476000')->get(),
            'taxRate' => Setting::taxRate(),
        ]);
    }

    public function store(VendorInvoiceRequest $request)
    {
        $invoice = $this->finance->postVendorInvoice($request->validated());

        return $this->done(redirect()->route('fi.documents.show', $invoice->fi_document_id),
            "Dokumen {$invoice->fiDocument->number} diposting di company code 1000 (invoice {$invoice->number}).");
    }
}
