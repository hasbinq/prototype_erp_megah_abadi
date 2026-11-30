<?php

namespace App\Models;

class Setting extends BaseModel
{
    protected $primaryKey = 'key';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $guarded = [];

    public static function get(string $key, $default = null)
    {
        return static::find($key)?->value ?? $default;
    }

    /** Tarif PPN disimpan di satu tempat (default 11%). */
    public static function taxRate(): float
    {
        return (float) static::get('tax_rate', 11) / 100;
    }
}
