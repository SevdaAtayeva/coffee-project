<?php

namespace Database\Factories;

use App\Models\Coffee;
use Illuminate\Database\Eloquent\Factories\Factory;

class CoffeeFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->randomElement([
                'Cappuccino',
                'Latte',
                'Espresso',
                'Americano',
                'Mocha',
                'Flat White',
                'Macchiato',
                'Ristretto'
            ]),
            'price' => fake()->randomFloat(2, 6, 14),
            'description' => fake()->sentence(12),
            'image' => null
        ];
    }
}