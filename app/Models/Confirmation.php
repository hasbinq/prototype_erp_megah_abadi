<?php

namespace App\Models;

use App\Models\Concerns\HasCreator;

class Confirmation extends BaseModel
{
    use HasCreator;

    protected $casts = [
        'yield_qty' => 'float', 'final' => 'boolean', 'qc_purity_ok' => 'boolean',
        'qc_weight_ok' => 'boolean', 'qc_visual_ok' => 'boolean', 'qc_avg_weight' => 'float',
    ];

    public function productionOrder()
    {
        return $this->belongsTo(ProductionOrder::class);
    }
}
