<?php

namespace App\Events;

use App\Models\Invoice;
use Illuminate\Foundation\Events\Dispatchable;

/**
 * I3 MM -> FI: invoice logistik (MIRO) membuat jurnal GR-IR + PPN Masukan / Hutang (open item vendor).
 */
class InvoiceReceiptPosted
{
    use Dispatchable;

    public function __construct(public Invoice $invoice)
    {
    }
}
