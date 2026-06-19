<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Blog;

class BlogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Blog::create([
            'title'=>'The Art of Coffee Brewing',
            'content' => 'Learn how to brew the perfect cup of coffee using professional techniques and fresh beans. 
At our coffee shop, we combine premium beans, expert barista skills, and a cozy atmosphere to create unforgettable coffee moments every day.',
            'image' => null
        ]);

        Blog::create([
            'title' => 'Why Coffee Shops Are Popular',
            'content' => 'Coffee shops have become social hubs for work, meetings and relaxation.',
            'image' => null
        ]);
        
    }
}
