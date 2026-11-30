<?php

namespace App\Models;

use App\Models\Concerns\HasCreator;

class PurchaseOrder extends BaseModel
{
    use HasCreator;

    protected $casts = ['doc_date' => 'date', 'net_value' => 'float'];

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function items()
    {
        return $this->hasMany(PurchaseOrderItem::class)->orderBy('item_no');
    }

    public function materialDocuments()
    {
        return $this->hasMany(MaterialDocument::class, 'ref_id')->where('ref_type', 'PO');
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }
}
