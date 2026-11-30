<?php

namespace App\Models\Concerns;

use App\Models\User;

/**
 * Setiap dokumen menyimpan "Created by" (syarat guideline: user tercatat di dokumen).
 */
trait HasCreator
{
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
