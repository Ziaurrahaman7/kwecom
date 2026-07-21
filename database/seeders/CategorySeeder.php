<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $img = fn (string $seed) => "https://picsum.photos/seed/{$seed}/700/900";

        $categories = [
            ['name' => 'Women', 'slug' => 'women', 'description' => 'Tailored essentials for the modern woman.', 'image' => $img('aurelia-cat-women')],
            ['name' => 'Men', 'slug' => 'men', 'description' => 'Timeless staples for everyday wear.', 'image' => $img('aurelia-cat-men')],
            ['name' => 'Accessories', 'slug' => 'accessories', 'description' => 'Finishing touches, thoughtfully made.', 'image' => $img('aurelia-cat-acc')],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(['slug' => $category['slug']], $category);
        }
    }
}
