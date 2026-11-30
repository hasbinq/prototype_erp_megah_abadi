<?php

namespace App\Models;

use App\Models\Concerns\HasCreator;

class Delivery extends BaseModel
{
    use HasCreator;

    protected $casts = ['delivery_date' => 'date', 'pgi_at' => 'datetime'];

    public function salesOrder()
    {
        return $this->belongsTo(SalesOrder::class);
    }

    public function items()
    {
        return $this->hasMany(DeliveryItem::class)->orderBy('item_no');
    }

    public function billing()
    {
        return $this->hasOne(Billing::class);
    }

    public function goodsIssue()
    {
        return $this->belongsTo(MaterialDocument::class, 'gi_material_document_id');
    }
}
