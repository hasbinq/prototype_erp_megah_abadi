<?php

namespace App\Models;

use App\Models\Concerns\HasCreator;

class FiDocument extends BaseModel
{
    use HasCreator;

    protected $casts = ['posting_date' => 'date', 'total' => 'float'];

    public const TYPES = [
        'SA' => 'Jurnal umum / saldo awal',
        'WE' => 'Goods receipt',
        'WA' => 'Goods issue',
        'RE' => 'Invoice logistik (MIRO)',
        'KR' => 'Invoice vendor (FB60)',
        'KZ' => 'Pembayaran vendor',
        'RV' => 'Billing',
        'DZ' => 'Pembayaran customer',
    ];

    public function lines()
    {
        return $this->hasMany(FiDocumentLine::class)->orderBy('line_no');
    }

    public function coDocuments()
    {
        return $this->hasMany(CoDocument::class);
    }
}
