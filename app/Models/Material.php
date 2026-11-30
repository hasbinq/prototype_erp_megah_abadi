<?php

namespace App\Models;

class Material extends BaseModel
{
    protected $casts = [
        'gross_weight' => 'float', 'net_weight' => 'float', 'purity' => 'float', 'sales_price' => 'float',
        'safety_stock' => 'float', 'moving_price' => 'float', 'valuated_qty' => 'float', 'valuated_value' => 'float',
    ];

    public const TYPES = ['RM' => 'Bahan Baku (ROH)', 'SC' => 'Semi Komponen (HALB)', 'FG' => 'Barang Jadi (FERT)'];

    public function uoms()
    {
        return $this->hasMany(MaterialUom::class);
    }

    public function bom()
    {
        return $this->hasOne(Bom::class);
    }

    public function lots()
    {
        return $this->hasMany(StockLot::class);
    }

    public function storageLocation()
    {
        return $this->belongsTo(StorageLocation::class, 'storage_location', 'code');
    }

    public function activityRate()
    {
        return $this->hasOne(ActivityRate::class);
    }

    /** Stok unrestricted (jumlah semua lot). */
    public function stockQty(): float
    {
        return round((float) $this->lots()->sum('qty'), 3);
    }

    public function label(): string
    {
        return $this->code.' '.$this->name;
    }

    /** Faktor konversi uom alternatif ke uom dasar (dual UoM batu). */
    public function toBase(string $uom): float
    {
        if ($uom === $this->base_uom) {
            return 1.0;
        }
        $alt = $this->uoms->firstWhere('uom', $uom);

        return $alt ? (float) $alt->to_base : 1.0;
    }
}
