<?php

namespace App\Events;

use App\Models\Billing;
use Illuminate\Foundation\Events\Dispatchable;

/**
 * I4 SD -> FI: billing (VF01) membuat jurnal Piutang / Pendapatan + PPN Keluaran (open item customer).
 */
class BillingDocumentCreated
{
    use Dispatchable;

    public function __construct(public Billing $billing)
    {
    }
}
