<?php

namespace App\Models;

class SalesOrderItem extends BaseModel
{
    protected $casts = [
        'qty' => 'float', 'price' => 'float', 'net_value' => 'float', 'confirmed_qty' => 'float',
        'requirement_qty' => 'float', 'delivered_qty' => 'float', 'billed_qty' => 'float',
    ];

    public function salesOrder()
    {
        return $this->belongsTo(SalesOrder::class);
    }

    public function material()
    {
        return $this->belongsTo(Material::class);
    }

    public function plannedOrders()
    {
        return $this->hasMany(PlannedOrder::class);
    }

    public function productionOrders()
    {
        return $this->hasMany(ProductionOrder::class);
    }

    public function deliveryItems()
    {
        return $this->hasMany(DeliveryItem::class);
    }

    public function openDeliveryQty(): float
    {
        return round($this->qty - $this->delivered_qty, 3);
    }
}
