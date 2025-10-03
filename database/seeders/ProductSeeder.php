<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $nasiGorengCategory = Category::where('slug', 'nasi-goreng')->first();
        $minumanCategory = Category::where('slug', 'minuman')->first();
        $tambahanCategory = Category::where('slug', 'tambahan')->first();

        $products = [
            // Nasi Goreng
            [
                'category_id' => $nasiGorengCategory->id,
                'name' => 'Nasi Goreng Spesial',
                'slug' => 'nasi-goreng-spesial',
                'description' => 'Nasi goreng dengan ayam, udang, telur, dan sayuran segar',
                'price' => 25000,
                'image' => 'assets/images/nasigorengspesial.jpg',
                'stock' => 50,
                'is_available' => true,
            ],
            [
                'category_id' => $nasiGorengCategory->id,
                'name' => 'Nasi Goreng Ayam',
                'slug' => 'nasi-goreng-ayam',
                'description' => 'Nasi goreng dengan potongan ayam yang gurih dan bumbu rahasia',
                'price' => 20000,
                'image' => 'assets/images/nasigorengayam.jpg',
                'stock' => 50,
                'is_available' => true,
            ],
            [
                'category_id' => $nasiGorengCategory->id,
                'name' => 'Nasi Goreng Seafood',
                'slug' => 'nasi-goreng-seafood',
                'description' => 'Nasi goreng dengan udang, cumi, dan ikan segar',
                'price' => 30000,
                'image' => 'assets/images/nasigorengseafood.jpg',
                'stock' => 30,
                'is_available' => true,
            ],
            [
                'category_id' => $nasiGorengCategory->id,
                'name' => 'Nasi Goreng Kampung',
                'slug' => 'nasi-goreng-kampung',
                'description' => 'Nasi goreng tradisional dengan ikan asin dan kerupuk',
                'price' => 18000,
                'image' => 'assets/images/nasigorengkampung.jpg',
                'stock' => 40,
                'is_available' => true,
            ],
            [
                'category_id' => $nasiGorengCategory->id,
                'name' => 'Nasi Goreng Vegetarian',
                'slug' => 'nasi-goreng-vegetarian',
                'description' => 'Nasi goreng dengan sayuran segar tanpa daging',
                'price' => 15000,
                'image' => 'assets/images/nasigorengvegetarian.jpg',
                'stock' => 25,
                'is_available' => true,
            ],
            
            // Minuman
            [
                'category_id' => $minumanCategory->id,
                'name' => 'Es Teh Manis',
                'slug' => 'es-teh-manis',
                'description' => 'Teh manis dingin yang menyegarkan',
                'price' => 5000,
                'image' => 'assets/images/estehmanis.jpg',
                'stock' => 100,
                'is_available' => true,
            ],
            [
                'category_id' => $minumanCategory->id,
                'name' => 'Es Jeruk',
                'slug' => 'es-jeruk',
                'description' => 'Jus jeruk segar dengan es batu',
                'price' => 8000,
                'image' => 'assets/images/esjeruk.jpg',
                'stock' => 50,
                'is_available' => true,
            ],
            [
                'category_id' => $minumanCategory->id,
                'name' => 'Teh Hangat',
                'slug' => 'teh-hangat',
                'description' => 'Teh hangat untuk menemani makanan',
                'price' => 3000,
                'image' => 'assets/images/tehhangat.jpg',
                'stock' => 100,
                'is_available' => true,
            ],
            
            // Tambahan
            [
                'category_id' => $tambahanCategory->id,
                'name' => 'Kerupuk',
                'slug' => 'kerupuk',
                'description' => 'Kerupuk renyah sebagai pelengkap',
                'price' => 2000,
                'stock' => 200,
                'is_available' => true,
            ],
            [
                'category_id' => $tambahanCategory->id,
                'name' => 'Telur Mata Sapi',
                'slug' => 'telur-mata-sapi',
                'description' => 'Telur mata sapi sebagai tambahan protein',
                'price' => 5000,
                'stock' => 50,
                'is_available' => true,
            ],
            [
                'category_id' => $tambahanCategory->id,
                'name' => 'Acar',
                'slug' => 'acar',
                'description' => 'Acar segar untuk menambah kesegaran',
                'price' => 3000,
                'stock' => 30,
                'is_available' => true,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}