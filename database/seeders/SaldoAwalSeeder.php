<?php

namespace Database\Seeders;

use App\Models\Material;
use App\Services\InventoryService;
use App\Services\PostingService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Saldo awal stok (movement 561) dan saldo bank, diposting lewat service yang sama
 * dengan transaksi biasa supaya neraca langsung seimbang.
 */
class SaldoAwalSeeder extends Seeder
{
    public function run(InventoryService $inventory, PostingService $posting): void
    {
        DB::transaction(function () use ($inventory, $posting) {
            $stock = [
                'RM-1001' => [10, null],     // emas 10 g (skenario demo: kurang untuk 10 cincin)
                'RM-1002' => [500, null],
                'RM-1003' => [10, null],
                'RM-1004' => [50, null],
                'RM-1005' => [100, null],
                'SC-2002' => [20, null],
                'FG-3002' => [5, 295000],    // stok kalung untuk contoh SO yang langsung terkonfirmasi
            ];
            $doc = $inventory->createDocument('561', null, null, 'Saldo awal stok');
            $lines = [];
            foreach ($stock as $code => [$qty, $price]) {
                $material = Material::where('code', $code)->first();
                $price ??= $material->moving_price;
                $value = round($qty * $price, 2);
                $inventory->receive($doc, $material, $qty, $value);
                $lines[] = ['gl' => $material->stock_account, 'dc' => 'D', 'amount' => $value, 'material_id' => $material->id,
                    'profit_center' => $material->profit_center, 'text' => 'Saldo awal '.$code];
            }
            $total = array_sum(array_column($lines, 'amount'));
            $lines[] = ['gl' => '390000', 'dc' => 'C', 'amount' => $total, 'text' => 'Saldo awal persediaan'];
            $fi = $posting->postFi('SA', ['text' => 'Saldo awal persediaan', 'reference' => $doc->number,
                'source_type' => 'MAT', 'source_id' => $doc->id], $lines);
            $doc->update(['fi_document_id' => $fi->id]);

            $posting->postFi('SA', ['text' => 'Saldo awal bank'], [
                ['gl' => '113100', 'dc' => 'D', 'amount' => 500000000, 'text' => 'Saldo awal Bank'],
                ['gl' => '390000', 'dc' => 'C', 'amount' => 500000000, 'text' => 'Modal disetor'],
            ]);
        });
    }
}
