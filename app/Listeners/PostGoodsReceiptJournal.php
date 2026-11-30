<?php

namespace App\Listeners;

use App\Events\GoodsReceiptPosted;
use App\Services\DocumentFlowService;
use App\Services\PostingService;
use App\Support\IntegrationLog;

/**
 * I3 MM -> FI: GR 101 atas PO. Dr Persediaan (300000/310000) / Cr 191100 GR/IR Clearing.
 */
class PostGoodsReceiptJournal
{
    public function __construct(private PostingService $posting, private IntegrationLog $log) {}

    public function handle(GoodsReceiptPosted $event): void
    {
        $doc = $event->document->load('items.material');
        $lines = [];
        foreach ($doc->items as $item) {
            $lines[] = ['gl' => $item->material->stock_account, 'dc' => 'D', 'amount' => $item->amount,
                'material_id' => $item->material_id, 'profit_center' => $item->material->profit_center,
                'text' => "GR {$item->material->code} lot {$item->lot_number}"];
            $lines[] = ['gl' => '191100', 'dc' => 'C', 'amount' => $item->amount, 'material_id' => $item->material_id,
                'text' => 'GR/IR '.$event->purchaseOrder->number];
        }
        $fi = $this->posting->postFi('WE', ['text' => 'GR PO '.$event->purchaseOrder->number, 'reference' => $doc->number,
            'source_type' => 'MAT', 'source_id' => $doc->id], $lines);
        $doc->update(['fi_document_id' => $fi->id]);
        DocumentFlowService::link($doc, $fi);
        $this->log->add('I3 MM→FI', "Dokumen FI {$fi->number}: Dr Persediaan / Cr GR/IR ".rupiah($fi->total).'.');
    }
}
