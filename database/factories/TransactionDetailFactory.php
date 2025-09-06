<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Product;
use App\Models\Transaction;

class TransactionDetailFactory extends Factory
{
    public function definition(): array
    {
        $product = Product::inRandomOrder()->first() ?? Product::factory()->create();
        $qty = fake()->numberBetween(1, 5);

        return [
            'transaction_id' => Transaction::factory(),
            'product_id' => $product->id,
            'amount' => $qty,
            'total_price' => $product->hpp * $qty,
        ];
    }
}
