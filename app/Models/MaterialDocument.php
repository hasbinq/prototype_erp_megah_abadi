<?php

namespace App\Models;

use App\Models\Concerns\HasCreator;

class MaterialDocument extends BaseModel
{
    use HasCreator;

    protected $casts = ['posting_date' => 'date'];

    public const MOVEMENTS = [
        '101' => 'GR ke gudang',
        '261' => 'GI untuk production order',
        '561' => 'Saldo awal stok',
        '601' => 'GI untuk delivery',
    ];

    public function items()
    {
        return $this->hasMany(MaterialDocumentItem::class)->orderBy('item_no');
    }

    public function fiDocument()
    {
        return $this->belongsTo(FiDocument::class);
    }

    public function totalAmount(): float
    {
        return round((float) $this->items()->sum('amount'), 2);
    }
}
