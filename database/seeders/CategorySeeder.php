<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Enums\CategoryStatusEnum;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        // Example categories
        $categories = [

        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
