<?php

namespace App\Events;

use App\Models\MaterialDocument;
use App\Models\PurchaseOrder;
use Illuminate\Foundation\Events\Dispatchable;

/**
 * I3 MM -> FI: GR atas PO (MIGO 101) membuat jurnal Persediaan / GR-IR.
 */
class GoodsReceiptPosted
{
    use Dispatchable;

    public function __construct(public MaterialDocument $document, public PurchaseOrder $purchaseOrder)
    {
    }
}
