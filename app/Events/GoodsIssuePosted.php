<?php

namespace App\Events;

use App\Models\Delivery;
use App\Models\MaterialDocument;
use Illuminate\Foundation\Events\Dispatchable;

/**
 * I4 SD -> FI: post goods issue (VL02N 601) membuat jurnal HPP / Persediaan FG.
 */
class GoodsIssuePosted
{
    use Dispatchable;

    public function __construct(public Delivery $delivery, public MaterialDocument $document)
    {
    }
}
