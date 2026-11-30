<?php

namespace App\Models;

use App\Models\Concerns\HasCreator;

class PlannedOrder extends BaseModel
{
    use HasCreator;

    protected $casts = ['qty' => 'float', 'start_date' => 'date', 'finish_date' => 'date'];

    public function material()
    {
        return $this->belongsTo(Material::class);
    }

    public function salesOrderItem()
    {
        return $this->belongsTo(SalesOrderItem::class);
    }

    public function productionOrder()
    {
        return $this->hasOne(ProductionOrder::class);
    }
}
