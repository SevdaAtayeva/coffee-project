<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\About;

class AboutSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         About::create([
            'title' => 'About Our Coffee Shop',
            'description' => 'We serve high quality coffee made from freshly roasted beans with love and passion.',
            'image' => null
        ]);

        About::create([
            'title' => 'Our Mission',
            'description' => 'To deliver the best coffee experience and create a warm environment for everyone.',
            'image' => null
        ]);
    }
}
