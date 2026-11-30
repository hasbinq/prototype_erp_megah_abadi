<?php

namespace App\Models;

class FiDocumentLine extends BaseModel
{
    protected $casts = ['amount' => 'float', 'is_open_item' => 'boolean', 'due_date' => 'date', 'cleared_at' => 'date'];

    public function document()
    {
        return $this->belongsTo(FiDocument::class, 'fi_document_id');
    }

    public function account()
    {
        return $this->belongsTo(GlAccount::class, 'gl_account', 'number');
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function material()
    {
        return $this->belongsTo(Material::class);
    }

    public function clearingDocument()
    {
        return $this->belongsTo(FiDocument::class, 'clearing_document_id');
    }

    public function signedAmount(): float
    {
        return $this->dc === 'D' ? $this->amount : -$this->amount;
    }
}
