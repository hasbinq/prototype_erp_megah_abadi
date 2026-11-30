<?php

namespace App\Models;

use App\Models\Concerns\HasCreator;

class Payment extends BaseModel
{
    use HasCreator;

    protected $casts = ['amount' => 'float', 'posting_date' => 'date'];

    public function fiDocument()
    {
        return $this->belongsTo(FiDocument::class);
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}
