<?php

namespace App\Listeners;

use App\Events\SalesOrderCreated;
use App\Services\MrpService;
use App\Services\SalesService;
use App\Support\IntegrationLog;

/**
 * I1 SD -> PP: cek ketersediaan FG. Jika kurang, kebutuhan masuk MD04 sebagai planned order.
 */
class PlanProductionForSalesOrder
{
    public function __construct(private MrpService $mrp, private SalesService $sales, private IntegrationLog $log) {}

    public function handle(SalesOrderCreated $event): void
    {
        $so = $event->salesOrder->load('items.material');
        $planned = $this->mrp->planForSalesOrder($so);
        $this->sales->refreshStatus($so->fresh('items'));

        foreach ($so->fresh('items')->items as $item) {
            $this->log->add('Cek stok', sprintf('Item %d %s: tersedia/dikonfirmasi %s, kurang %s %s.',
                $item->item_no, $item->material->code, qty($item->confirmed_qty, 0), qty($item->requirement_qty, 0), $item->uom));
        }
        foreach ($planned as $plo) {
            $this->log->add('I1 SD→PP', "Planned Order {$plo->number} dibuat untuk ".qty($plo->qty, 0)." {$plo->uom} {$plo->material->code} (lihat MD04).");
        }
    }
}
