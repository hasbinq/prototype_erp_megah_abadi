<?php

namespace App\Models;

class CostCenter extends BaseModel
{
    protected $primaryKey = 'code';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $guarded = [];

    protected $casts = ['valid_from' => 'date', 'valid_to' => 'date'];

    public const CATEGORIES = ['F' => 'Produksi', 'H' => 'Servis', 'V' => 'Penjualan', 'W' => 'Administrasi'];

    public function plans()
    {
        return $this->hasMany(CostCenterPlan::class, 'cost_center', 'code');
    }

    public function coLines()
    {
        return $this->hasMany(CoLine::class, 'cost_center', 'code');
    }
}
