<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Vendor;
use Illuminate\Database\Seeder;

class PartnerSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['VEND-01', 'PT Logam Mulia Sejahtera', 'Pemasok emas & perak', 'Jakarta', 30],
            ['VEND-02', 'CV Batu Permata Nusantara', 'Pemasok batu', 'Martapura', 30],
            ['VEND-03', 'CV Kemasan Prima', 'Pemasok kotak & kait', 'Surabaya', 14],
            ['VEND-04', 'Toko ATK Sentosa', 'Non-stok (FB60)', 'Surabaya', 0],
        ] as [$code, $name, $cat, $city, $terms]) {
            Vendor::create(['code' => $code, 'name' => $name, 'category' => $cat, 'city' => $city,
                'payment_terms_days' => $terms, 'recon_account' => '160000']);
        }

        foreach ([
            ['CUST-01', 'Toko Megah Abadi Pusat', '10', 'Surabaya', 30],
            ['CUST-02', 'Toko Megah Abadi Cabang Surabaya', '20', 'Surabaya', 30],
            ['CUST-03', 'Reseller Perhiasan Cahaya', '10', 'Sidoarjo', 14],
        ] as [$code, $name, $dc, $city, $terms]) {
            Customer::create(['code' => $code, 'name' => $name, 'dist_channel' => $dc, 'city' => $city,
                'payment_terms_days' => $terms, 'recon_account' => '140000']);
        }
    }
}
