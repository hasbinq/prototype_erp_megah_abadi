<?php

namespace App\Models;

class Bom extends BaseModel
{
    protected $casts = ['base_qty' => 'float', 'loss_percent' => 'float'];

    public function material()
    {
        return $this->belongsTo(Material::class);
    }

    public function items()
    {
        return $this->hasMany(BomItem::class)->orderBy('item_no');
    }

    /**
     * Berat FG dihitung dari komposisi BOM (wishlist):
     * logam tanpa susut + batu (ct x 0,2 g).
     */
    public function computedWeight(): float
    {
        $weight = 0.0;
        $lossFactor = 1 + $this->loss_percent / 100;
        foreach ($this->items as $item) {
            $c = $item->component;
            if ($item->is_metal) {
                // kebutuhan murni sudah termasuk susut, kembalikan ke berat bersih logam
                $pure = $c->type === 'RM' && $c->purity >= 0.99 ? $item->qty / $lossFactor * $c->purity : $item->qty;
                $weight += $pure;
            } elseif ($c->base_uom === 'pcs' && $c->uoms->firstWhere('uom', 'ct')) {
                $ctPerPcs = 1 / (float) $c->uoms->firstWhere('uom', 'ct')->to_base;
                $weight += $item->qty * $ctPerPcs * 0.2;
            }
        }

        return round($weight / $this->base_qty, 3);
    }
}
