<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    /**
     * Seed the products table.
     */
    public function run(): void
    {
        // Clear existing data
        DB::table('products')->truncate();

        // Insert multiple products
        DB::table('products')->insert([
            [
                'name' => 'ghghgchg',
                'qty' => 10,
                'description' => 'rhthtjhtyuuyyjujuikuy',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'hgjhh',
                'qty' => 25,
                'description' => 'ffhghghghghytuyuu',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'gffjggfgfgfhgfhf',
                'qty' => 50,
                'description' => 'ghgfhghghghggh',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
