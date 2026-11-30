<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Data demo PT Megah Abadi (sesuai dokumen desain integrasi & master data).
     */
    public function run(): void
    {
        $this->call([
            OrganisasiSeeder::class,
            AkuntansiSeeder::class,
            MaterialSeeder::class,
            PartnerSeeder::class,
            UserSeeder::class,
            SaldoAwalSeeder::class,
        ]);
    }
}
