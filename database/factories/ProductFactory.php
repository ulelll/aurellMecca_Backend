<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        return [
            'sku' => strtoupper(fake()->bothify('SKU-####')),
            'name' => fake()->word(),
            'hpp' => fake()->numberBetween(10000, 500000),
            'stock' => fake()->numberBetween(0, 100),
            'status' => fake()->randomElement(['available', 'unavailable']),
        ];
    }
}
