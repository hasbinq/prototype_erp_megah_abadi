<?php

namespace App\Models;

class DeliveryItem extends BaseModel
{
    protected $casts = ['qty' => 'float'];

    public function material()
    {
        return $this->belongsTo(Material::class);
    }

    public function delivery()
    {
        return $this->belongsTo(Delivery::class);
    }

    public function salesOrderItem()
    {
        return $this->belongsTo(SalesOrderItem::class);
    }
}
