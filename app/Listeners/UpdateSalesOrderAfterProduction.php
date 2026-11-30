<?php

namespace App\Listeners;

use App\Events\ProductionOrderConfirmed;
use App\Services\SalesService;
use App\Support\IntegrationLog;

/**
 * Hasil produksi menutup kebutuhan SO: status SO berubah dari Menunggu Produksi menjadi Confirmed.
 */
class UpdateSalesOrderAfterProduction
{
    public function __construct(private SalesService $sales, private IntegrationLog $log) {}

    public function handle(ProductionOrderConfirmed $event): void
    {
        $item = $event->order->salesOrderItem;
        if (! $item) {
            return;
        }
        $covered = min($item->requirement_qty, $event->order->confirmed_qty);
        $item->update([
            'confirmed_qty' => round($item->confirmed_qty + $covered, 3),
            'requirement_qty' => round($item->requirement_qty - $covered, 3),
        ]);
        $so = $item->salesOrder()->first();
        $this->sales->refreshStatus($so);
        $this->log->add('I1 SD→PP', "Kebutuhan Sales Order {$so->number} terpenuhi, status sekarang {$so->fresh()->statusLabel()}.");
    }
}
