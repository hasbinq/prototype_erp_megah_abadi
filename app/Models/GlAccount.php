<?php

namespace App\Models;

class GlAccount extends BaseModel
{
    protected $primaryKey = 'number';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $guarded = [];
}
