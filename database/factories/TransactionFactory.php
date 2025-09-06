<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Transaction>
 */
class TransactionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'no_penjualan' => strtoupper(fake()->bothify('TRX-#####')),
            'total_price' => 0, 
            'discount_type' => null,
            'discount_value' => 0,
            'tax_value' => 0,
            'final_price' => 0,
            'status' => fake()->randomElement(['pending', 'completed', 'canceled']),
        ];
    }
}
