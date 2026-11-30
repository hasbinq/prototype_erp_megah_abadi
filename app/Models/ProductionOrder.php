<?php

namespace App\Models;

use App\Models\Concerns\HasCreator;

class ProductionOrder extends BaseModel
{
    use HasCreator;

    protected $casts = [
        'qty' => 'float', 'confirmed_qty' => 'float', 'material_cost' => 'float', 'activity_cost' => 'float',
        'start_date' => 'date', 'finish_date' => 'date', 'released_at' => 'datetime', 'confirmed_at' => 'datetime',
    ];

    public const STATUSES = [
        'CRTD' => 'Created',
        'REL' => 'Released',
        'CNF' => 'Confirmed',
        'TECO' => 'Technically Complete',
    ];

    public function material()
    {
        return $this->belongsTo(Material::class);
    }

    public function components()
    {
        return $this->hasMany(ProductionOrderComponent::class)->orderBy('item_no');
    }

    public function plannedOrder()
    {
        return $this->belongsTo(PlannedOrder::class);
    }

    public function salesOrderItem()
    {
        return $this->belongsTo(SalesOrderItem::class);
    }

    public function parent()
    {
        return $this->belongsTo(ProductionOrder::class, 'parent_production_order_id');
    }

    public function requisitions()
    {
        return $this->hasMany(PurchaseRequisition::class);
    }

    public function confirmations()
    {
        return $this->hasMany(Confirmation::class);
    }

    public function coLines()
    {
        return $this->hasMany(CoLine::class);
    }

    public function totalCost(): float
    {
        return round($this->material_cost + $this->activity_cost, 2);
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }
}
