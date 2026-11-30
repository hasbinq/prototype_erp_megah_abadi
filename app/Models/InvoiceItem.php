<?php

namespace App\Models;

class InvoiceItem extends BaseModel
{
    protected $casts = ['qty' => 'float', 'amount' => 'float'];

    public function material()
    {
        return $this->belongsTo(Material::class);
    }
}
