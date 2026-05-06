<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $cat1 = Category::create(['name' => 'Daging Ayam', 'description' => 'Produk olahan daging ayam']);
        $cat2 = Category::create(['name' => 'Daging Sapi', 'description' => 'Produk olahan daging sapi']);
        $cat3 = Category::create(['name' => 'Sayuran', 'description' => 'Produk sayuran beku']);

        Product::create(['category_id' => $cat1->id, 'name' => 'Nugget Ayam 500g', 'stock' => 50, 'unit' => 'pcs', 'purchase_price' => 35000, 'selling_price' => 45000, 'minimum_stock' => 10, 'weight_size' => '500 gram', 'storage_location' => 'Freezer A1']);
        Product::create(['category_id' => $cat1->id, 'name' => 'Sosis Ayam Bakar', 'stock' => 15, 'unit' => 'pack', 'purchase_price' => 25000, 'selling_price' => 35000, 'minimum_stock' => 20, 'weight_size' => '10 pcs', 'storage_location' => 'Freezer A2']);
        Product::create(['category_id' => $cat2->id, 'name' => 'Bakso Sapi Super', 'stock' => 0, 'unit' => 'pack', 'purchase_price' => 40000, 'selling_price' => 50000, 'minimum_stock' => 15, 'weight_size' => '50 pcs', 'storage_location' => 'Freezer B1']);
        Product::create(['category_id' => $cat3->id, 'name' => 'Mixed Vegetables', 'stock' => 30, 'unit' => 'kg', 'purchase_price' => 15000, 'selling_price' => 20000, 'minimum_stock' => 10, 'weight_size' => '1 kg', 'storage_location' => 'Freezer C1']);
        Product::create(['category_id' => $cat1->id, 'name' => 'Spicy Chicken Wings', 'stock' => 10, 'unit' => 'pack', 'purchase_price' => 45000, 'selling_price' => 55000, 'minimum_stock' => 15, 'weight_size' => '500 gram', 'storage_location' => 'Freezer A1']);
    }
}
