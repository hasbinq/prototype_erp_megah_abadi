<?php

namespace App\Models;

class NumberRange extends BaseModel
{
    protected $primaryKey = 'object';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $guarded = [];
}
