<?php

namespace Database\Seeders;

use App\Models\ActivityRate;
use App\Models\Bom;
use App\Models\Material;
use Illuminate\Database\Seeder;

class MaterialSeeder extends Seeder
{
    public function run(): void
    {
        $m = [];
        $rows = [
            // kode, nama, tipe, uom, gudang, harga, kadar, berat, PC, procurement, delivery days, produksi days, harga jual, grup
            ['RM-1001', 'Emas Murni 24K (99,9%)', 'RM', 'g', '0001', 1950000, 0.999, null, 'PC-01', 'F', 3, 0, null, 'LOGAM-EMAS'],
            ['RM-1002', 'Perak Murni 999', 'RM', 'g', '0001', 18000, 0.999, null, 'PC-02', 'F', 3, 0, null, 'LOGAM-PERAK'],
            ['RM-1003', 'Paduan Logam (alloy)', 'RM', 'g', '0001', 25000, null, null, 'PC-01', 'F', 3, 0, null, 'LOGAM-PADUAN'],
            ['RM-1004', 'Batu Zirkonia 3 mm', 'RM', 'pcs', '0001', 15000, null, 0.03, 'PC-01', 'F', 7, 0, null, 'BATU'],
            ['RM-1005', 'Kotak Perhiasan', 'RM', 'pcs', '0001', 10000, null, null, 'PC-01', 'F', 5, 0, null, 'KEMASAN'],
            ['SC-2001', 'Rantai Emas 18K', 'SC', 'g', '0002', 0, 0.75, null, 'PC-01', 'E', 0, 2, null, 'SEMI-RANTAI'],
            ['SC-2002', 'Kait / Pengunci', 'SC', 'pcs', '0002', 35000, null, null, 'PC-01', 'F', 5, 0, null, 'SEMI-FINDINGS'],
            ['FG-3001', 'Cincin Emas 18K Zirkonia 3 g', 'FG', 'pcs', '0003', 0, 0.75, 3.03, 'PC-01', 'E', 0, 3, 5500000, 'FG-CINCIN'],
            ['FG-3002', 'Kalung Perak 925 10 g', 'FG', 'pcs', '0003', 0, 0.925, 10, 'PC-02', 'E', 0, 3, 450000, 'FG-KALUNG'],
            ['FG-3003', 'Gelang Emas 18K 5 g', 'FG', 'pcs', '0003', 0, 0.75, 5, 'PC-01', 'E', 0, 3, 9200000, 'FG-GELANG'],
        ];
        $account = ['RM' => '300000', 'SC' => '310000', 'FG' => '792000'];
        foreach ($rows as [$code, $name, $type, $uom, $sloc, $price, $purity, $weight, $pc, $proc, $pdt, $prodDays, $sales, $group]) {
            $m[$code] = Material::create([
                'code' => $code, 'name' => $name, 'type' => $type, 'base_uom' => $uom, 'material_group' => $group,
                'gross_weight' => $weight, 'net_weight' => $weight, 'purity' => $purity, 'storage_location' => $sloc,
                'profit_center' => $pc, 'sales_price' => $sales, 'purchasing_group' => $proc === 'F' ? 'B01' : null,
                'procurement_type' => $proc, 'mrp_type' => 'PD', 'lot_size' => 'EX', 'planned_delivery_days' => $pdt,
                'production_days' => $prodDays, 'safety_stock' => 0, 'price_control' => 'V', 'moving_price' => $price,
                'stock_account' => $account[$type],
            ]);
        }

        // Dual UoM batu: 1 pcs = 0,15 ct  ->  1 ct = 6,666667 pcs
        $m['RM-1004']->uoms()->create(['uom' => 'ct', 'to_base' => round(1 / 0.15, 6)]);

        // BOM (CS03) dengan rumus kadar & susut
        $this->bom($m['FG-3001'], 1, 2, 'Cincin 18K 3 g, susut emas 2%', [
            [$m['RM-1001'], 2.297, 'g', true, '3 × 0,75 ÷ 0,999 × 1,02'],
            [$m['RM-1003'], 0.750, 'g', true, '3 − (2,252 × 0,999)'],
            [$m['RM-1004'], 1, 'pcs', false, 'tetap'],
            [$m['RM-1005'], 1, 'pcs', false, 'tetap'],
        ]);
        $this->bom($m['FG-3002'], 1, 3, 'Kalung perak 925 10 g, susut perak 3%', [
            [$m['RM-1002'], 9.538, 'g', true, '10 × 0,925 ÷ 0,999 × 1,03'],
            [$m['RM-1003'], 0.750, 'g', true, '10 − (9,260 × 0,999)'],
            [$m['SC-2002'], 1, 'pcs', false, 'tetap'],
            [$m['RM-1005'], 1, 'pcs', false, 'tetap'],
        ]);
        $this->bom($m['FG-3003'], 1, 0, 'Gelang emas 18K (BOM bertingkat dengan rantai SC-2001)', [
            [$m['SC-2001'], 4.8, 'g', true, 'rantai 4,8 g'],
            [$m['SC-2002'], 1, 'pcs', false, 'tetap'],
            [$m['RM-1005'], 1, 'pcs', false, 'tetap'],
        ]);
        $this->bom($m['SC-2001'], 1, 2, 'Rantai emas 18K per 1 g, susut emas 2%', [
            [$m['RM-1001'], 0.766, 'g', true, '1 × 0,75 ÷ 0,999 × 1,02'],
            [$m['RM-1003'], 0.250, 'g', true, '1 − (0,751 × 0,999)'],
        ]);

        // Activity rate CC-PROD (ongkos produksi)
        foreach (['FG-3001' => 150000, 'FG-3002' => 60000, 'FG-3003' => 200000, 'SC-2001' => 30000] as $code => $rate) {
            ActivityRate::create(['material_id' => $m[$code]->id, 'cost_center' => 'CC-PROD', 'rate' => $rate]);
        }
    }

    private function bom(Material $fg, float $base, float $loss, string $note, array $items): void
    {
        $bom = Bom::create(['material_id' => $fg->id, 'base_qty' => $base, 'loss_percent' => $loss, 'note' => $note]);
        foreach ($items as $i => [$comp, $qty, $uom, $metal, $formula]) {
            $bom->items()->create(['item_no' => ($i + 1) * 10, 'component_id' => $comp->id, 'qty' => $qty,
                'uom' => $uom, 'is_metal' => $metal, 'formula' => $formula]);
        }
    }
}
