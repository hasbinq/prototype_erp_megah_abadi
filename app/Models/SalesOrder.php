<?php

namespace App\Models;

use App\Models\Concerns\HasCreator;

class SalesOrder extends BaseModel
{
    use HasCreator;

    protected $casts = [
        'doc_date' => 'date', 'req_delivery_date' => 'date', 'net_value' => 'float', 'tax_amount' => 'float',
    ];

    public const STATUSES = [
        'CONFIRMED' => 'Confirmed',
        'WAITING_PRODUCTION' => 'Menunggu Produksi',
        'PARTIALLY_DELIVERED' => 'Terkirim Sebagian',
        'DELIVERED' => 'Terkirim (PGI)',
        'BILLED' => 'Sudah Ditagih',
        'COMPLETED' => 'Completed',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function items()
    {
        return $this->hasMany(SalesOrderItem::class)->orderBy('item_no');
    }

    public function deliveries()
    {
        return $this->hasMany(Delivery::class);
    }

    public function billings()
    {
        return $this->hasMany(Billing::class);
    }

    public function grossValue(): float
    {
        return round($this->net_value + $this->tax_amount, 2);
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }
}
