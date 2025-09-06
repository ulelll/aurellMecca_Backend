<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory(5)->create();
        Product::factory(20)->create();

        Transaction::factory(10)->create()->each(function ($trx) {
            $details = TransactionDetail::factory(fake()->numberBetween(1, 3))->create([
                'transaction_id' => $trx->id,
            ]);

            $total = $details->sum('total_price');
            $trx->update([
                'total_price' => $total,
                'final_price' => $total,
            ]);
        });
    }
}
