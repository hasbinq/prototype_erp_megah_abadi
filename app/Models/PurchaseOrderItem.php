<?php

namespace App\Models;

class PurchaseOrderItem extends BaseModel
{
    protected $casts = [
        'order_qty' => 'float', 'qty' => 'float', 'price' => 'float', 'net_value' => 'float',
        'received_qty' => 'float', 'invoiced_qty' => 'float', 'delivery_date' => 'date',
    ];

    public function purchaseOrder()
    {
        return $this->belongsTo(PurchaseOrder::class);
    }

    public function material()
    {
        return $this->belongsTo(Material::class);
    }

    public function requisition()
    {
        return $this->belongsTo(PurchaseRequisition::class, 'purchase_requisition_id');
    }

    public function openGrQty(): float
    {
        return round($this->qty - $this->received_qty, 3);
    }

    public function openInvoiceQty(): float
    {
        return round($this->received_qty - $this->invoiced_qty, 3);
    }
}
