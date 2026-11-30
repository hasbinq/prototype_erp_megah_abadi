<?php

namespace App\Listeners;

use App\Events\InvoiceReceiptPosted;
use App\Services\DocumentFlowService;
use App\Services\PostingService;
use App\Support\IntegrationLog;

/**
 * I3 MM -> FI: MIRO. Dr 191100 GR/IR + Dr 154000 PPN Masukan / Cr 160000 Hutang Usaha (open item FBL1N).
 */
class PostInvoiceReceiptJournal
{
    public function __construct(private PostingService $posting, private IntegrationLog $log) {}

    public function handle(InvoiceReceiptPosted $event): void
    {
        $inv = $event->invoice->load('vendor', 'purchaseOrder');
        $fi = $this->posting->postFi('RE', ['text' => 'Invoice PO '.$inv->purchaseOrder->number, 'reference' => $inv->reference,
            'source_type' => 'INV', 'source_id' => $inv->id, 'posting_date' => $inv->posting_date->toDateString()], [
                ['gl' => '191100', 'dc' => 'D', 'amount' => $inv->net_amount, 'text' => 'GR/IR '.$inv->purchaseOrder->number],
                ['gl' => '154000', 'dc' => 'D', 'amount' => $inv->tax_amount, 'text' => 'PPN Masukan'],
                ['gl' => '160000', 'dc' => 'C', 'amount' => $inv->gross_amount, 'vendor_id' => $inv->vendor_id, 'open_item' => true,
                    'due_date' => $inv->posting_date->copy()->addDays($inv->vendor->payment_terms_days),
                    'text' => 'Hutang '.$inv->vendor->code.' inv '.$inv->number],
            ]);
        $inv->update(['fi_document_id' => $fi->id]);
        DocumentFlowService::link($inv, $fi);
        $this->log->add('I3 MM→FI', "Dokumen FI {$fi->number}: open item vendor {$inv->vendor->code} ".rupiah($inv->gross_amount).' (FBL1N).');
    }
}
