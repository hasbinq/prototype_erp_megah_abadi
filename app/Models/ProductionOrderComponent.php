<?php

namespace App\Models;

class ProductionOrderComponent extends BaseModel
{
    protected $casts = ['required_qty' => 'float', 'withdrawn_qty' => 'float'];

    public function productionOrder()
    {
        return $this->belongsTo(ProductionOrder::class);
    }

    public function material()
    {
        return $this->belongsTo(Material::class);
    }
}
