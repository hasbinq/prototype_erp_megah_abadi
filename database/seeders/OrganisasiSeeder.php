<?php

namespace Database\Seeders;

use App\Models\CompanyCode;
use App\Models\NumberRange;
use App\Models\Plant;
use App\Models\Setting;
use App\Models\StorageLocation;
use Illuminate\Database\Seeder;

class OrganisasiSeeder extends Seeder
{
    public function run(): void
    {
        CompanyCode::create(['code' => '1000', 'name' => 'PT Megah Abadi', 'currency' => 'IDR', 'controlling_area' => '1000']);
        Plant::create(['code' => '1000', 'name' => 'Pabrik Perhiasan', 'company_code' => '1000']);
        StorageLocation::insert([
            ['code' => '0001', 'name' => 'Gudang Bahan Baku', 'plant_code' => '1000', 'material_type' => 'RM'],
            ['code' => '0002', 'name' => 'Gudang Semi Komponen', 'plant_code' => '1000', 'material_type' => 'SC'],
            ['code' => '0003', 'name' => 'Gudang Barang Jadi', 'plant_code' => '1000', 'material_type' => 'FG'],
        ]);

        Setting::insert([
            ['key' => 'tax_rate', 'value' => '11', 'description' => 'Tarif PPN (%) untuk PO, invoice, dan billing'],
            ['key' => 'company_name', 'value' => 'PT Megah Abadi', 'description' => 'Nama perusahaan'],
            ['key' => 'client', 'value' => '100', 'description' => 'Client login'],
        ]);

        // Number range ala SAP: nomor berikutnya = current_number + 1
        $ranges = [
            ['PR', 'Purchase Requisition', '', 10000000, 0],
            ['PO', 'Purchase Order', '', 4500000000, 0],
            ['MATDOC', 'Material Document', '', 5000000000, 0],
            ['INV', 'Invoice (MIRO/FB60)', '', 5100000000, 0],
            ['SO', 'Sales Order', '', 1000000, 0],
            ['DLV', 'Outbound Delivery', '', 80000000, 0],
            ['BIL', 'Billing Document', '', 90000000, 0],
            ['PLO', 'Planned Order', 'PLO-', 0, 6],
            ['PRD', 'Production Order', 'PRD', 1000000, 0],
            ['CNF', 'Confirmation', 'CNF', 0, 6],
            ['FI', 'Dokumen FI', '', 100000000, 0],
            ['CO', 'Dokumen CO', '', 200000000, 0],
            ['LOT-RM', 'Lot bahan baku', '', 0, 4],
            ['LOT-SC', 'Lot semi komponen', '', 0, 4],
            ['LOT-FG', 'Lot barang jadi', '', 0, 4],
        ];
        foreach ($ranges as [$obj, $desc, $prefix, $current, $pad]) {
            NumberRange::create(['object' => $obj, 'description' => $desc, 'prefix' => $prefix,
                'current_number' => $current, 'pad_length' => $pad]);
        }
    }
}
