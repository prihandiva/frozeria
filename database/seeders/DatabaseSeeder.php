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
        // SEED CATEGORIES
        $cat1 = Category::create([
            'name' => 'Daging Ayam',
            'description' => 'Produk frozen berbahan dasar ayam seperti nugget, sayap, dan olahan lainnya.'
        ]);

        $cat2 = Category::create([
            'name' => 'Sosis',
            'description' => 'Berbagai jenis sosis frozen berkualitas, baik sosis ayam maupun sapi.'
        ]);

        $cat3 = Category::create([
            'name' => 'Seafood',
            'description' => 'Produk frozen hasil laut dan olahannya seperti crab stick dan shrimp roll.'
        ]);

        $cat4 = Category::create([
            'name' => 'Kentang Frozen',
            'description' => 'Kentang potong beku siap goreng dengan berbagai jenis potongan.'
        ]);

        $cat5 = Category::create([
            'name' => 'Dimsum',
            'description' => 'Camilan frozen oriental seperti siomay, hakau, dan dimsum lainnya.'
        ]);

        $cat6 = Category::create([
            'name' => 'Daging Sapi',
            'description' => 'Produk olahan daging sapi frozen yang siap masak.'
        ]);

        $cat7 = Category::create([
            'name' => 'Sayuran',
            'description' => 'Aneka sayuran beku yang praktis untuk masakan sehat.'
        ]);

        // SEED PRODUCTS WITH VARIED STATUS
        
        // 1. Daging Ayam
        Product::create([
            'category_id' => $cat1->id,
            'name' => 'Fiesta Chicken Nugget 500gr',
            'stock' => 50,
            'unit' => 'pcs',
            'purchase_price' => 32000,
            'selling_price' => 38000,
            'minimum_stock' => 10,
            'weight_size' => '500 gram',
            'storage_location' => 'Freezer A1',
            'description' => 'Nugget ayam favorit keluarga dengan rasa yang gurih dan renyah.'
        ]); // STATUS: AMAN

        Product::create([
            'category_id' => $cat1->id,
            'name' => 'Fiesta Spicy Wing 400gr',
            'stock' => 5,
            'unit' => 'pcs',
            'purchase_price' => 34000,
            'selling_price' => 41000,
            'minimum_stock' => 10,
            'weight_size' => '400 gram',
            'storage_location' => 'Freezer A1',
            'description' => 'Sayap ayam bumbu pedas yang siap goreng, cocok untuk camilan atau lauk.'
        ]); // STATUS: BAHAYA (DI BAWAH MINIMUM)

        Product::create([
            'category_id' => $cat1->id,
            'name' => 'Champ Chicken Nugget 250gr',
            'stock' => 0,
            'unit' => 'pcs',
            'purchase_price' => 17000,
            'selling_price' => 22000,
            'minimum_stock' => 20,
            'weight_size' => '250 gram',
            'storage_location' => 'Freezer A2',
            'description' => 'Nugget ayam ekonomis dengan kualitas rasa yang tetap terjaga.'
        ]); // STATUS: HABIS

        Product::create([
            'category_id' => $cat1->id,
            'name' => 'Okey Nugget Ayam 500gr',
            'stock' => 12,
            'unit' => 'pcs',
            'purchase_price' => 24000,
            'selling_price' => 30000,
            'minimum_stock' => 10,
            'weight_size' => '500 gram',
            'storage_location' => 'Freezer A2',
            'description' => 'Nugget ayam dengan harga terjangkau dan rasa yang lezat.'
        ]); // STATUS: MENIPIS (MENDEKATI MINIMUM)

        Product::create([
            'category_id' => $cat1->id,
            'name' => 'Fiesta Crispy Bubble 500gr',
            'stock' => 0,
            'unit' => 'pcs',
            'purchase_price' => 30000,
            'selling_price' => 36000,
            'minimum_stock' => 5,
            'weight_size' => '500 gram',
            'storage_location' => 'Freezer A1',
            'description' => 'Nugget ayam dengan lapisan tepung bubble yang ekstra renyah.'
        ]); // STATUS: HABIS

        Product::create([
            'category_id' => $cat1->id,
            'name' => 'So Good Chicken Karaage 400gr',
            'stock' => 8,
            'unit' => 'pcs',
            'purchase_price' => 33000,
            'selling_price' => 39000,
            'minimum_stock' => 15,
            'weight_size' => '400 gram',
            'storage_location' => 'Freezer B2',
            'description' => 'Ayam goreng ala Jepang yang juicy di dalam dan renyah di luar.'
        ]); // STATUS: BAHAYA

        // 2. Sosis
        Product::create([
            'category_id' => $cat2->id,
            'name' => 'So Nice Sosis Ayam 375gr',
            'stock' => 15,
            'unit' => 'pcs',
            'purchase_price' => 18000,
            'selling_price' => 24000,
            'minimum_stock' => 15,
            'weight_size' => '375 gram',
            'storage_location' => 'Freezer B1',
            'description' => 'Sosis ayam serbaguna untuk berbagai masakan.'
        ]); // STATUS: BAHAYA (PAS MINIMUM)

        Product::create([
            'category_id' => $cat2->id,
            'name' => 'Champ Sosis Sapi 500gr',
            'stock' => 12,
            'unit' => 'pcs',
            'purchase_price' => 28000,
            'selling_price' => 34000,
            'minimum_stock' => 10,
            'weight_size' => '500 gram',
            'storage_location' => 'Freezer B2',
            'description' => 'Sosis sapi dengan rasa daging yang mantap.'
        ]); // STATUS: MENIPIS

        Product::create([
            'category_id' => $cat2->id,
            'name' => 'Fiesta Chicken Sausage 500gr',
            'stock' => 45,
            'unit' => 'pcs',
            'purchase_price' => 27000,
            'selling_price' => 33000,
            'minimum_stock' => 8,
            'weight_size' => '500 gram',
            'storage_location' => 'Freezer B1',
            'description' => 'Sosis ayam premium dengan tekstur yang lembut.'
        ]); // STATUS: AMAN

        // 3. Seafood
        Product::create([
            'category_id' => $cat3->id,
            'name' => 'Akumo Shrimp Roll 250gr',
            'stock' => 2,
            'unit' => 'pcs',
            'purchase_price' => 26000,
            'selling_price' => 32000,
            'minimum_stock' => 5,
            'weight_size' => '250 gram',
            'storage_location' => 'Freezer C2',
            'description' => 'Olahan udang gulung yang lezat untuk bekal anak.'
        ]); // STATUS: BAHAYA

        Product::create([
            'category_id' => $cat3->id,
            'name' => 'Minaku Crab Stick 250gr',
            'stock' => 0,
            'unit' => 'pcs',
            'purchase_price' => 19000,
            'selling_price' => 25000,
            'minimum_stock' => 5,
            'weight_size' => '250 gram',
            'storage_location' => 'Freezer C3',
            'description' => 'Stik rasa kepiting untuk pelengkap suki atau salad.'
        ]); // STATUS: HABIS

        // 4. Kentang Frozen
        Product::create([
            'category_id' => $cat4->id,
            'name' => 'Belfoods Kentang Goreng 1kg',
            'stock' => 30,
            'unit' => 'pack',
            'purchase_price' => 42000,
            'selling_price' => 50000,
            'minimum_stock' => 5,
            'weight_size' => '1 kg',
            'storage_location' => 'Freezer C1',
            'description' => 'Kentang goreng renyah ukuran 1 kg.'
        ]); // STATUS: AMAN

        Product::create([
            'category_id' => $cat4->id,
            'name' => 'Golden Farm Shoestring Fries 1kg',
            'stock' => 6,
            'unit' => 'pack',
            'purchase_price' => 45000,
            'selling_price' => 55000,
            'minimum_stock' => 5,
            'weight_size' => '1 kg',
            'storage_location' => 'Freezer C1',
            'description' => 'Kentang potong memanjang (shoestring) kualitas restoran.'
        ]); // STATUS: MENIPIS

        // 5. Dimsum
        Product::create([
            'category_id' => $cat5->id,
            'name' => 'Dimsum Ayam Udang 500gr',
            'stock' => 18,
            'unit' => 'pack',
            'purchase_price' => 35000,
            'selling_price' => 42000,
            'minimum_stock' => 20,
            'weight_size' => '500 gram',
            'storage_location' => 'Freezer D1',
            'description' => 'Dimsum ayam udang dengan saus sambal yang nikmat.'
        ]); // STATUS: BAHAYA

        Product::create([
            'category_id' => $cat5->id,
            'name' => 'Hakau Udang Frozen',
            'stock' => 0,
            'unit' => 'pack',
            'purchase_price' => 40000,
            'selling_price' => 48000,
            'minimum_stock' => 4,
            'weight_size' => '20 pcs',
            'storage_location' => 'Freezer D1',
            'description' => 'Hakau udang dengan kulit transparan yang kenyal.'
        ]); // STATUS: HABIS

        Product::create([
            'category_id' => $cat5->id,
            'name' => 'Siomay Ayam Frozen 500gr',
            'stock' => 7,
            'unit' => 'pack',
            'purchase_price' => 32000,
            'selling_price' => 40000,
            'minimum_stock' => 5,
            'weight_size' => '500 gram',
            'storage_location' => 'Freezer D2',
            'description' => 'Siomay ayam praktis tinggal kukus.'
        ]); // STATUS: MENIPIS

        // 6. Sayuran
        Product::create([
            'category_id' => $cat7->id,
            'name' => 'Mixed Vegetables 500gr',
            'stock' => 25,
            'unit' => 'pack',
            'purchase_price' => 22000,
            'selling_price' => 28000,
            'minimum_stock' => 10,
            'weight_size' => '500 gram',
            'storage_location' => 'Freezer E1',
            'description' => 'Campuran jagung, wortel, dan buncis beku.'
        ]); // STATUS: AMAN
    }
}
