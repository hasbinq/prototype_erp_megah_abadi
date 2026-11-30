<?php

namespace App\Events;

use App\Models\MaterialDocument;
use App\Models\ProductionOrder;
use Illuminate\Foundation\Events\Dispatchable;

/**
 * I2 PP -> MM/CO: final confirmation (CO15) sudah menggerakkan stok; listener membuat jurnal FI/CO dan memperbarui SO.
 */
class ProductionOrderConfirmed
{
    use Dispatchable;

    public function __construct(public ProductionOrder $order, public MaterialDocument $goodsIssue, public MaterialDocument $goodsReceipt)
    {
    }
}
