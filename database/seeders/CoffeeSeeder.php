<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Coffee;

class CoffeeSeeder extends Seeder
{
    public function run(): void
    {
        Coffee::create([
            'name' => 'Cappuccino',
            'price' => 6,
            'description' => 'Classic Italian coffee with creamy milk foam',
            'image' => null
        ]);

        Coffee::create([
            'name' => 'Latte',
            'price' => 7,
            'description' => 'Smooth milk coffee with soft taste',
            'image' => null
        ]);

        Coffee::create([
            'name' => 'Espresso',
            'price' => 5,
            'description' => 'Strong and pure coffee shot',
            'image' => null
        ]);

        Coffee::create([
            'name' => 'Americano',
            'price' => 6,
            'description' => 'Espresso with hot water',
            'image' => null
        ]);

        Coffee::create([
            'name' => 'Mocha',
            'price' => 8,
            'description' => 'Chocolate flavored coffee',
            'image' => null
        ]);

        Coffee::create([
            'name' => 'Flat White',
            'price' => 7,
            'description' => 'Espresso with velvety milk',
            'image' => null
        ]);

        Coffee::create([
            'name' => 'Macchiato',
            'price' => 6,
            'description' => 'Espresso with a small amount of milk',
            'image' => null
        ]);

        Coffee::create([
            'name' => 'Ristretto',
            'price' => 5,
            'description' => 'Short and strong espresso',
            'image' => null
        ]);

        Coffee::create([
            'name' => 'Irish Coffee',
            'price' => 10,
            'description' => 'Coffee with cream and sugar (non-alcoholic version)',
            'image' => null
        ]);

        Coffee::create([
            'name' => 'Cold Brew',
            'price' => 8,
            'description' => 'Slow brewed cold coffee',
            'image' => null
        ]);

        Coffee::create([
            'name' => 'Turkish Coffee',
            'price' => 6,
            'description' => 'Traditional strong coffee',
            'image' => null
        ]);

        Coffee::create([
            'name' => 'Affogato',
            'price' => 9,
            'description' => 'Espresso with ice cream',
            'image' => null
        ]);

        Coffee::create([
            'name' => 'Cortado',
            'price' => 7,
            'description' => 'Espresso balanced with warm milk',
            'image' => null
        ]);

        Coffee::create([
            'name' => 'Iced Latte',
            'price' => 8,
            'description' => 'Cold milk coffee with ice',
            'image' => null
        ]);

        Coffee::create([
            'name' => 'Honey Coffee',
            'price' => 7,
            'description' => 'Coffee with natural honey sweetness',
            'image' => null
        ]);

        Coffee::create([
            'name' => 'Vanilla Latte',
            'price' => 8,
            'description' => 'Latte with vanilla flavor',
            'image' => null
        ]);
    }
}