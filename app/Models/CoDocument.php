<?php

namespace App\Models;

use App\Models\Concerns\HasCreator;

class CoDocument extends BaseModel
{
    use HasCreator;

    protected $casts = ['posting_date' => 'date'];

    public function lines()
    {
        return $this->hasMany(CoLine::class);
    }

    public function fiDocument()
    {
        return $this->belongsTo(FiDocument::class);
    }
}
