<?php

namespace App\Listeners;

use App\Events\BillingDocumentCreated;
use App\Services\DocumentFlowService;
use App\Services\PostingService;
use App\Support\IntegrationLog;

/**
 * I4 SD -> FI: VF01. Dr 140000 Piutang (open item FBL5N) / Cr 800000 Pendapatan per profit center + Cr 175000 PPN Keluaran.
 */
class PostBillingJournal
{
    public function __construct(private PostingService $posting, private IntegrationLog $log) {}

    public function handle(BillingDocumentCreated $event): void
    {
        $bil = $event->billing->load('items.material', 'customer');
        $lines = [[
            'gl' => '140000', 'dc' => 'D', 'amount' => $bil->gross_amount, 'customer_id' => $bil->customer_id, 'open_item' => true,
            'due_date' => $bil->billing_date->copy()->addDays($bil->customer->payment_terms_days),
            'text' => 'Piutang '.$bil->customer->code.' billing '.$bil->number,
        ]];
        foreach ($bil->items as $item) {
            $lines[] = ['gl' => '800000', 'dc' => 'C', 'amount' => $item->net_value, 'profit_center' => $item->profit_center,
                'material_id' => $item->material_id, 'customer_id' => $bil->customer_id, 'text' => 'Pendapatan '.$item->material->code];
        }
        $lines[] = ['gl' => '175000', 'dc' => 'C', 'amount' => $bil->tax_amount, 'text' => 'PPN Keluaran'];

        $fi = $this->posting->postFi('RV', ['text' => 'Billing '.$bil->number, 'reference' => $bil->number,
            'source_type' => 'BIL', 'source_id' => $bil->id, 'posting_date' => $bil->billing_date->toDateString()], $lines);
        $bil->update(['fi_document_id' => $fi->id]);
        DocumentFlowService::link($bil, $fi);
        $this->log->add('I4 SD→FI', "Dokumen FI {$fi->number}: open item customer {$bil->customer->code} ".rupiah($bil->gross_amount).' (FBL5N).');
    }
}
