<?php

namespace App\Listeners;

use App\Events\ProductionOrderConfirmed;
use App\Services\DocumentFlowService;
use App\Services\PostingService;
use App\Support\IntegrationLog;

/**
 * I2 PP -> FI/CO: jurnal pemakaian bahan, alokasi ongkos produksi, dan GR hasil produksi.
 *  - GI 261 : Dr 400000 Biaya Pemakaian Bahan (objek CO: production order, CC-PROD) / Cr Persediaan RM/SC
 *  - CO saja: Dr production order / Cr CC-PROD, cost element sekunder 943000 (ongkos produksi)
 *  - GR 101 : Dr Persediaan FG/SC / Cr 895000 Output Produksi (kredit ke production order)
 */
class PostProductionCosts
{
    public function __construct(private PostingService $posting, private IntegrationLog $log) {}

    public function handle(ProductionOrderConfirmed $event): void
    {
        $order = $event->order->load('material');
        $pc = $order->material->profit_center;

        // 1. Pemakaian bahan
        $gi = $event->goodsIssue->load('items.material');
        $lines = [];
        foreach ($gi->items as $item) {
            $lines[] = ['gl' => '400000', 'dc' => 'D', 'amount' => $item->amount, 'cost_center' => $order->cost_center,
                'production_order_id' => $order->id, 'profit_center' => $pc, 'material_id' => $item->material_id,
                'text' => "Pemakaian {$item->material->code} untuk {$order->number}"];
            $lines[] = ['gl' => $item->material->stock_account, 'dc' => 'C', 'amount' => $item->amount,
                'material_id' => $item->material_id, 'profit_center' => $item->material->profit_center,
                'text' => "GI 261 {$item->material->code} lot {$item->lot_number}"];
        }
        $fiGi = $this->posting->postFi('WA', ['text' => 'GI 261 '.$order->number, 'reference' => $gi->number,
            'source_type' => 'MAT', 'source_id' => $gi->id], $lines);
        $gi->update(['fi_document_id' => $fiGi->id]);
        DocumentFlowService::link($gi, $fiGi);

        // 2. Alokasi ongkos produksi (hanya CO, cost element sekunder)
        if ($order->activity_cost > 0) {
            $co = $this->posting->postCo('RKL', 'Ongkos produksi '.$order->number, [
                ['cost_element' => '943000', 'production_order_id' => $order->id, 'profit_center' => $pc,
                    'amount' => $order->activity_cost, 'text' => 'Ongkos produksi dibebankan ke order'],
                ['cost_element' => '943000', 'cost_center' => $order->cost_center,
                    'amount' => -$order->activity_cost, 'text' => 'Kredit '.$order->cost_center.' (alokasi ke '.$order->number.')'],
            ]);
            DocumentFlowService::link($order, $co, 'Alokasi aktivitas');
        }

        // 3. GR hasil produksi
        $gr = $event->goodsReceipt->load('items.material');
        $value = $gr->items->sum('amount');
        $fiGr = $this->posting->postFi('WE', ['text' => 'GR 101 '.$order->number, 'reference' => $gr->number,
            'source_type' => 'MAT', 'source_id' => $gr->id], [
                ['gl' => $order->material->stock_account, 'dc' => 'D', 'amount' => $value, 'material_id' => $order->material_id,
                    'profit_center' => $pc, 'text' => "GR {$order->material->code} lot {$order->lot_number}"],
                ['gl' => '895000', 'dc' => 'C', 'amount' => $value, 'profit_center' => $pc,
                    'text' => 'Output produksi '.$order->number],
            ]);
        $gr->update(['fi_document_id' => $fiGr->id]);
        DocumentFlowService::link($gr, $fiGr);
        $co = $this->posting->postCo('GR', 'Output '.$order->number, [
            ['cost_element' => '895000', 'production_order_id' => $order->id, 'profit_center' => $pc,
                'amount' => -$value, 'text' => 'Kredit order dari GR hasil produksi'],
        ], $fiGr);
        DocumentFlowService::link($fiGr, $co, 'FI -> CO');

        $this->log->add('I2 PP→MM', "GI 261 {$gi->number} (komponen keluar) dan GR 101 {$gr->number} (lot {$order->lot_number}).");
        $this->log->add('I2 PP→CO', sprintf('Jurnal FI %s (bahan %s) dan %s (FG %s); ongkos produksi %s dibebankan ke order dari %s.',
            $fiGi->number, rupiah($order->material_cost), $fiGr->number, rupiah($value), rupiah($order->activity_cost), $order->cost_center));
    }
}
