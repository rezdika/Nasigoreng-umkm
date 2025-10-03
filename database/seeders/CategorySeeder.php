<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Nasi Goreng',
                'slug' => 'nasi-goreng',
                'description' => 'Berbagai varian nasi goreng dengan cita rasa autentik',
                'is_active' => true,
            ],
            [
                'name' => 'Minuman',
                'slug' => 'minuman',
                'description' => 'Minuman segar untuk menemani hidangan Anda',
                'is_active' => true,
            ],
            [
                'name' => 'Tambahan',
                'slug' => 'tambahan',
                'description' => 'Pelengkap untuk menyempurnakan pesanan Anda',
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}