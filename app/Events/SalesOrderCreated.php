<?php

namespace App\Events;

use App\Models\SalesOrder;
use Illuminate\Foundation\Events\Dispatchable;

/**
 * I1 SD -> PP: sales order baru (VA01) memicu cek ketersediaan dan kebutuhan produksi.
 */
class SalesOrderCreated
{
    use Dispatchable;

    public function __construct(public SalesOrder $salesOrder)
    {
    }
}
