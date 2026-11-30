<?php

namespace App\Listeners;

use App\Events\ProductionOrderReleased;
use App\Services\MrpService;
use App\Support\IntegrationLog;

/**
 * I2 PP -> MM: komponen yang tidak cukup setelah release menjadi purchase requisition.
 */
class CreateRequisitionsForComponentShortage
{
    public function __construct(private MrpService $mrp, private IntegrationLog $log) {}

    public function handle(ProductionOrderReleased $event): void
    {
        $created = $this->mrp->coverComponentShortage($event->order);
        $this->log->add('I2 PP→MM', 'Komponen direservasi untuk '.$event->order->number.'.');
        foreach ($created as $text) {
            $this->log->add('I2 PP→MM', $text.' dibuat otomatis karena stok komponen kurang.');
        }
    }
}
