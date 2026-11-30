<?php

namespace App\Models;

class CoLine extends BaseModel
{
    protected $casts = ['amount' => 'float'];

    public function document()
    {
        return $this->belongsTo(CoDocument::class, 'co_document_id');
    }

    public function productionOrder()
    {
        return $this->belongsTo(ProductionOrder::class);
    }
}
