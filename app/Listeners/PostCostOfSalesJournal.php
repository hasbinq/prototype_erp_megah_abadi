<?php

namespace App\Listeners;

use App\Events\GoodsIssuePosted;
use App\Services\DocumentFlowService;
use App\Services\PostingService;
use App\Support\IntegrationLog;

/**
 * I4 SD -> FI: PGI 601. Dr 500000 HPP (per profit center) / Cr 792000 Persediaan FG.
 */
class PostCostOfSalesJournal
{
    public function __construct(private PostingService $posting, private IntegrationLog $log) {}

    public function handle(GoodsIssuePosted $event): void
    {
        $doc = $event->document->load('items.material');
        $lines = [];
        foreach ($doc->items as $item) {
            $pc = $item->material->profit_center;
            $lines[] = ['gl' => '500000', 'dc' => 'D', 'amount' => $item->amount, 'profit_center' => $pc,
                'material_id' => $item->material_id, 'text' => "HPP {$item->material->code} lot {$item->lot_number}"];
            $lines[] = ['gl' => $item->material->stock_account, 'dc' => 'C', 'amount' => $item->amount, 'profit_center' => $pc,
                'material_id' => $item->material_id, 'text' => 'GI 601 delivery '.$event->delivery->number];
        }
        $fi = $this->posting->postFi('WA', ['text' => 'PGI '.$event->delivery->number, 'reference' => $doc->number,
            'source_type' => 'MAT', 'source_id' => $doc->id], $lines);
        $doc->update(['fi_document_id' => $fi->id]);
        DocumentFlowService::link($doc, $fi);
        $this->log->add('I4 SD→FI', "Dokumen FI {$fi->number}: Dr HPP / Cr Persediaan FG ".rupiah($fi->total).'.');
    }
}
