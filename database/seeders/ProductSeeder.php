<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\tbl_products;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for ($i = 1; $i <= 15; $i++) {
            tbl_products::create([
                'name' => "Product $i",
                'sku' => "SKU00$i",
                'price' => rand(100, 999),
                'stock' => rand(5, 20),
                'is_active' => 1,
            ]);
        }
    }
}
