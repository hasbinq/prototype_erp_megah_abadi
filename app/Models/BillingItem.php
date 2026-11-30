<?php

namespace App\Models;

class BillingItem extends BaseModel
{
    protected $casts = ['qty' => 'float', 'price' => 'float', 'net_value' => 'float'];

    public function material()
    {
        return $this->belongsTo(Material::class);
    }
}
