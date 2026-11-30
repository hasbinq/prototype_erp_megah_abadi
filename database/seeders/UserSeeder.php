<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /** Password demo sama untuk semua user (lihat README), disimpan sebagai hash. */
    public const DEMO_PASSWORD = 'megah123';

    public function run(): void
    {
        $favorites = [
            'ADMIN' => ['VA01', 'MD04', 'CO15', 'MIGO', 'S_ALR_87013611'],
            'PURCH' => ['ME53N', 'ME21N', 'ME23N'],
            'WH' => ['MIGO', 'VL01N', 'VL02N', 'MMBE'],
            'PPIC' => ['MD04', 'CO01', 'CO15'],
            'SALES' => ['VA01', 'VA03', 'VF01'],
            'FIN' => ['MIRO', 'F-53', 'F-28', 'FB60'],
            'CTRL' => ['S_ALR_87013611', 'KSB1', 'KP06'],
        ];
        foreach ([
            ['ADMIN', 'Administrator ERP', 'ADMIN'],
            ['PURCH-01', 'Staf Purchasing', 'PURCH'],
            ['WH-01', 'Staf Gudang', 'WH'],
            ['PPIC-01', 'Staf PPIC', 'PPIC'],
            ['SALES-01', 'Staf Sales', 'SALES'],
            ['FIN-01', 'Staf Finance', 'FIN'],
            ['CTRL-01', 'Staf Controlling', 'CTRL'],
        ] as [$username, $name, $role]) {
            $user = User::create(['username' => $username, 'name' => $name, 'role' => $role, 'password' => self::DEMO_PASSWORD]);
            foreach ($favorites[$role] as $tcode) {
                $user->favorites()->create(['tcode' => $tcode]);
            }
        }
    }
}
