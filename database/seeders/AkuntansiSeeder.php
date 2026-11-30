<?php

namespace Database\Seeders;

use App\Models\CostCenter;
use App\Models\CostCenterPlan;
use App\Models\GlAccount;
use App\Models\ProfitCenter;
use Illuminate\Database\Seeder;

class AkuntansiSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            ['113100', 'Bank', 'BS', null],
            ['140000', 'Piutang Usaha', 'BS', null],
            ['154000', 'PPN Masukan', 'BS', null],
            ['160000', 'Hutang Usaha', 'BS', null],
            ['175000', 'PPN Keluaran', 'BS', null],
            ['191100', 'GR/IR Clearing', 'BS', null],
            ['300000', 'Persediaan Bahan Baku', 'BS', null],
            ['310000', 'Persediaan Semi Komponen', 'BS', null],
            ['390000', 'Modal / Saldo Awal', 'BS', null],
            ['792000', 'Persediaan Barang Jadi', 'BS', null],
            ['400000', 'Biaya Pemakaian Bahan', 'PL', 'primer'],
            ['476000', 'Biaya Perlengkapan Kantor', 'PL', 'primer'],
            ['500000', 'Harga Pokok Penjualan', 'PL', 'primer'],
            ['800000', 'Pendapatan Penjualan', 'PL', 'pendapatan'],
            ['895000', 'Output Produksi (lawan GR FG/SC)', 'PL', 'primer'],
            ['943000', 'Alokasi Ongkos Produksi', 'CO', 'sekunder'],
        ];
        foreach ($accounts as [$no, $name, $type, $ce]) {
            GlAccount::create(['number' => $no, 'name' => $name, 'type' => $type, 'cost_element' => $ce]);
        }

        ProfitCenter::insert([
            ['code' => 'PC-01', 'name' => 'Perhiasan Emas'],
            ['code' => 'PC-02', 'name' => 'Perhiasan Perak'],
        ]);

        $from = '2026-01-01';
        $to = '9999-12-31';
        foreach ([
            ['CC-PROD', 'Produksi', 'F', 'Kepala Produksi', 'PC-01'],
            ['CC-GDG', 'Gudang', 'H', 'Kepala Gudang', 'PC-01'],
            ['CC-SLS', 'Penjualan & Marketing', 'V', 'Manajer Penjualan', 'PC-01'],
            ['CC-ADM', 'Administrasi', 'W', 'Manajer Administrasi', 'PC-01'],
        ] as [$code, $name, $cat, $person, $pc]) {
            CostCenter::create(['code' => $code, 'name' => $name, 'category' => $cat, 'person_responsible' => $person,
                'profit_center' => $pc, 'valid_from' => $from, 'valid_to' => $to]);
        }

        // Rencana biaya tahun berjalan (KP06) untuk laporan S_ALR_87013611
        $year = (int) now()->format('Y');
        foreach ([
            ['CC-PROD', '400000', 50000000],
            ['CC-PROD', '943000', -2000000],
            ['CC-ADM', '476000', 2000000],
            ['CC-GDG', '476000', 500000],
            ['CC-SLS', '476000', 1000000],
        ] as [$cc, $gl, $amt]) {
            CostCenterPlan::create(['cost_center' => $cc, 'gl_account' => $gl, 'fiscal_year' => $year, 'plan_amount' => $amt]);
        }
    }
}
