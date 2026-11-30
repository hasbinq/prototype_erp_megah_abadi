<?php

namespace App\Events;

use App\Models\ProductionOrder;
use Illuminate\Foundation\Events\Dispatchable;

/**
 * I2 PP -> MM: release production order mereservasi komponen; kekurangan menjadi PR.
 */
class ProductionOrderReleased
{
    use Dispatchable;

    public function __construct(public ProductionOrder $order)
    {
    }
}
