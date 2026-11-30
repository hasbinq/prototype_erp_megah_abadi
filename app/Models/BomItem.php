<?php

namespace App\Models;

class BomItem extends BaseModel
{
    protected $casts = ['qty' => 'float', 'is_metal' => 'boolean'];

    public function component()
    {
        return $this->belongsTo(Material::class, 'component_id');
    }
}
