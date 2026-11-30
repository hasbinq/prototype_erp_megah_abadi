<?php

namespace App\Models;

use App\Models\Concerns\HasCreator;

class Invoice extends BaseModel
{
    use HasCreator;

    protected $casts = [
        'invoice_date' => 'date', 'posting_date' => 'date',
        'net_amount' => 'float', 'tax_amount' => 'float', 'gross_amount' => 'float',
    ];

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function purchaseOrder()
    {
        return $this->belongsTo(PurchaseOrder::class);
    }

    public function items()
    {
        return $this->hasMany(InvoiceItem::class)->orderBy('item_no');
    }

    public function fiDocument()
    {
        return $this->belongsTo(FiDocument::class);
    }

    public function isPaid(): bool
    {
        return $this->fiDocument?->lines()->where('is_open_item', true)->whereNotNull('clearing_document_id')->exists() ?? false;
    }
}
