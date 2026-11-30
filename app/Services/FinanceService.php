<?php

namespace App\Services;

use App\Exceptions\ErpException;
use App\Models\Billing;
use App\Models\FiDocumentLine;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\PurchaseOrder;
use App\Models\Setting;
use App\Models\Vendor;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Financial Accounting: FB60 (invoice non-stok), F-53 (bayar vendor), F-28 (terima bayar customer).
 */
class FinanceService
{
    public function __construct(private PostingService $posting, private SalesService $sales) {}

    /** FB60: invoice vendor non-stok, wajib cost center (muncul di S_ALR_87013611). */
    public function postVendorInvoice(array $data): Invoice
    {
        return DB::transaction(function () use ($data) {
            $vendor = Vendor::findOrFail($data['vendor_id']);
            $net = round((float) $data['net_amount'], 2);
            $tax = ! empty($data['with_tax']) ? round($net * Setting::taxRate(), 2) : 0;
            $invoice = Invoice::create([
                'number' => NumberRangeFactory::next('INV'),
                'type' => 'FB60',
                'vendor_id' => $vendor->id,
                'invoice_date' => $data['invoice_date'],
                'posting_date' => now()->toDateString(),
                'reference' => $data['reference'] ?? null,
                'text' => $data['text'],
                'net_amount' => $net,
                'tax_amount' => $tax,
                'gross_amount' => round($net + $tax, 2),
                'created_by' => Auth::id(),
            ]);
            $invoice->items()->create([
                'item_no' => 10, 'amount' => $net, 'gl_account' => $data['gl_account'],
                'cost_center' => $data['cost_center'], 'text' => $data['text'],
            ]);
            $fi = $this->posting->postFi('KR', ['text' => $data['text'], 'reference' => $data['reference'] ?? null,
                'source_type' => 'INV', 'source_id' => $invoice->id], [
                    ['gl' => $data['gl_account'], 'dc' => 'D', 'amount' => $net, 'cost_center' => $data['cost_center'], 'text' => $data['text']],
                    ['gl' => '154000', 'dc' => 'D', 'amount' => $tax, 'text' => 'PPN Masukan'],
                    ['gl' => '160000', 'dc' => 'C', 'amount' => $invoice->gross_amount, 'vendor_id' => $vendor->id, 'open_item' => true,
                        'due_date' => now()->addDays($vendor->payment_terms_days)->toDateString(), 'text' => 'Hutang '.$vendor->code.' inv '.$invoice->number],
                ]);
            $invoice->update(['fi_document_id' => $fi->id]);
            DocumentFlowService::link($invoice, $fi);

            return $invoice;
        });
    }

    /** F-53 (vendor) / F-28 (customer): bayar open item terpilih dan clearing. */
    public function pay(string $type, array $lineIds, ?string $date = null): Payment
    {
        return DB::transaction(function () use ($type, $lineIds, $date) {
            $partnerCol = $type === 'VENDOR' ? 'vendor_id' : 'customer_id';
            $recon = $type === 'VENDOR' ? '160000' : '140000';
            $lines = FiDocumentLine::whereIn('id', $lineIds)->where('gl_account', $recon)
                ->where('is_open_item', true)->whereNull('clearing_document_id')->lockForUpdate()->get();
            if ($lines->isEmpty()) {
                throw new ErpException('Pilih minimal satu open item yang belum lunas.');
            }
            if ($lines->pluck($partnerCol)->unique()->count() > 1) {
                throw new ErpException('Open item yang dipilih harus dari satu partner.');
            }
            $partnerId = $lines->first()->$partnerCol;
            $amount = round($lines->sum(fn ($l) => $l->dc === 'C' ? $l->amount : -$l->amount) * ($type === 'VENDOR' ? 1 : -1), 2);
            $date ??= now()->toDateString();

            $partnerLine = ['gl' => $recon, 'dc' => $type === 'VENDOR' ? 'D' : 'C', 'amount' => $amount,
                $partnerCol => $partnerId, 'open_item' => true, 'text' => $type === 'VENDOR' ? 'Pembayaran hutang' : 'Penerimaan piutang'];
            $bankLine = ['gl' => '113100', 'dc' => $type === 'VENDOR' ? 'C' : 'D', 'amount' => $amount, 'text' => 'Bank'];

            $fi = $this->posting->postFi($type === 'VENDOR' ? 'KZ' : 'DZ', ['text' => $type === 'VENDOR' ? 'F-53 bayar vendor' : 'F-28 terima pembayaran',
                'posting_date' => $date], $type === 'VENDOR' ? [$partnerLine, $bankLine] : [$bankLine, $partnerLine]);

            // clearing: open item lama dan baris pembayaran ditandai lunas oleh dokumen ini
            FiDocumentLine::whereIn('id', $lines->pluck('id'))->update(['clearing_document_id' => $fi->id, 'cleared_at' => $date]);
            $fi->lines()->where('gl_account', $recon)->update(['clearing_document_id' => $fi->id, 'cleared_at' => $date]);

            $payment = Payment::create([
                'type' => $type, $partnerCol => $partnerId, 'amount' => $amount, 'bank_account' => '113100',
                'posting_date' => $date, 'fi_document_id' => $fi->id, 'created_by' => Auth::id(),
            ]);

            // document flow: invoice/billing -> pembayaran, dan status PO/SO diperbarui
            foreach ($lines as $line) {
                $src = $line->document;
                if ($src->source_type === 'INV' && ($inv = Invoice::find($src->source_id))) {
                    DocumentFlowService::link($inv, $payment, 'Clearing');
                    if ($inv->purchase_order_id) {
                        PurchaseOrder::whereKey($inv->purchase_order_id)->update(['status' => 'PAID']);
                    }
                }
                if ($src->source_type === 'BIL' && ($bil = Billing::find($src->source_id))) {
                    DocumentFlowService::link($bil, $payment, 'Clearing');
                    $this->sales->refreshStatus($bil->salesOrder);
                }
            }

            return $payment;
        });
    }
}
