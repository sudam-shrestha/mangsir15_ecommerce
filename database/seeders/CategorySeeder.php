<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        // Array order decides the position.
        $categories = [
            'T-Shirts',
            'Shirts',
            'Hoodies & Sweatshirts',
            'Jackets',
            'Jeans',
            'Trousers',
            'Shorts',
            'Activewear',
        ];

        foreach ($categories as $index => $name) {
            // Matched by slug, so running the seeder again creates no duplicates.
            Category::updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'name' => $name,
                    'position' => $index + 1,
                    'meta_title' => "{$name} for Men and Women",
                    'meta_keywords' => Str::lower("{$name}, clothing, fashion"),
                    'meta_description' => "Shop our collection of {$name} for men and women.",
                ]
            );
        }
    }
}
