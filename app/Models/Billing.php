<?php

namespace App\Models;

use App\Models\Concerns\HasCreator;

class Billing extends BaseModel
{
    use HasCreator;

    protected $casts = [
        'billing_date' => 'date', 'net_amount' => 'float', 'tax_amount' => 'float', 'gross_amount' => 'float',
    ];

    public function delivery()
    {
        return $this->belongsTo(Delivery::class);
    }

    public function salesOrder()
    {
        return $this->belongsTo(SalesOrder::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function items()
    {
        return $this->hasMany(BillingItem::class)->orderBy('item_no');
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
