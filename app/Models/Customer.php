<?php

namespace App\Models;

class Customer extends BaseModel
{
    public function salesOrders()
    {
        return $this->hasMany(SalesOrder::class);
    }

    public function label(): string
    {
        return $this->code.' '.$this->name;
    }
}
