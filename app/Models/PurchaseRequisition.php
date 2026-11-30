<?php

namespace App\Models;

use App\Models\Concerns\HasCreator;

class PurchaseRequisition extends BaseModel
{
    use HasCreator;

    protected $casts = ['qty' => 'float', 'delivery_date' => 'date'];

    public function material()
    {
        return $this->belongsTo(Material::class);
    }

    public function productionOrder()
    {
        return $this->belongsTo(ProductionOrder::class);
    }

    public function poItems()
    {
        return $this->hasMany(PurchaseOrderItem::class);
    }
}
