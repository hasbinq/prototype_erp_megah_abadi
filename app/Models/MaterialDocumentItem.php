<?php

namespace App\Models;

class MaterialDocumentItem extends BaseModel
{
    protected $casts = ['qty' => 'float', 'amount' => 'float'];

    public function materialDocument()
    {
        return $this->belongsTo(MaterialDocument::class);
    }

    public function material()
    {
        return $this->belongsTo(Material::class);
    }
}
