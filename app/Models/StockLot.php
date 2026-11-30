<?php

namespace App\Models;

class StockLot extends BaseModel
{
    protected $casts = ['qty' => 'float', 'initial_qty' => 'float', 'weight_gram' => 'float'];

    public function material()
    {
        return $this->belongsTo(Material::class);
    }

    public function productionOrder()
    {
        return $this->belongsTo(ProductionOrder::class);
    }

    public function purchaseOrder()
    {
        return $this->belongsTo(PurchaseOrder::class);
    }

    public function materialDocument()
    {
        return $this->belongsTo(MaterialDocument::class);
    }
}
