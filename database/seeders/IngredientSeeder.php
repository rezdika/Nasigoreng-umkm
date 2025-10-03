<?php

namespace Database\Seeders;

use App\Models\Ingredient;
use App\Models\Product;
use Illuminate\Database\Seeder;

class IngredientSeeder extends Seeder
{
    public function run(): void
    {
        // Create ingredients
        $ingredients = [
            [
                'name' => 'Beras',
                'unit' => 'kg',
                'cost_per_unit' => 12000,
                'stock_quantity' => 50,
                'description' => 'Beras premium untuk nasi goreng'
            ],
            [
                'name' => 'Telur Ayam',
                'unit' => 'pcs',
                'cost_per_unit' => 2500,
                'stock_quantity' => 100,
                'description' => 'Telur ayam segar'
            ],
            [
                'name' => 'Minyak Goreng',
                'unit' => 'liter',
                'cost_per_unit' => 15000,
                'stock_quantity' => 20,
                'description' => 'Minyak goreng untuk memasak'
            ],
            [
                'name' => 'Bawang Merah',
                'unit' => 'kg',
                'cost_per_unit' => 25000,
                'stock_quantity' => 10,
                'description' => 'Bawang merah segar'
            ],
            [
                'name' => 'Bawang Putih',
                'unit' => 'kg',
                'cost_per_unit' => 30000,
                'stock_quantity' => 8,
                'description' => 'Bawang putih segar'
            ],
            [
                'name' => 'Kecap Manis',
                'unit' => 'ml',
                'cost_per_unit' => 20,
                'stock_quantity' => 2000,
                'description' => 'Kecap manis untuk bumbu'
            ],
            [
                'name' => 'Ayam Fillet',
                'unit' => 'kg',
                'cost_per_unit' => 35000,
                'stock_quantity' => 15,
                'description' => 'Daging ayam fillet segar'
            ],
            [
                'name' => 'Udang',
                'unit' => 'kg',
                'cost_per_unit' => 80000,
                'stock_quantity' => 5,
                'description' => 'Udang segar untuk seafood'
            ],
            [
                'name' => 'Sosis',
                'unit' => 'pcs',
                'cost_per_unit' => 3000,
                'stock_quantity' => 50,
                'description' => 'Sosis ayam berkualitas'
            ],
            [
                'name' => 'Cabai Merah',
                'unit' => 'kg',
                'cost_per_unit' => 20000,
                'stock_quantity' => 3,
                'description' => 'Cabai merah segar'
            ],
            [
                'name' => 'Garam',
                'unit' => 'kg',
                'cost_per_unit' => 5000,
                'stock_quantity' => 5,
                'description' => 'Garam dapur'
            ],
            [
                'name' => 'Merica Bubuk',
                'unit' => 'gram',
                'cost_per_unit' => 100,
                'stock_quantity' => 500,
                'description' => 'Merica bubuk untuk bumbu'
            ]
        ];

        foreach ($ingredients as $ingredient) {
            Ingredient::create($ingredient);
        }

        // Update product cost prices based on ingredients
        $this->updateProductCosts();
    }

    private function updateProductCosts()
    {
        $products = Product::all();
        
        foreach ($products as $product) {
            $costPrice = 0;
            
            // Calculate cost based on product name (simplified calculation)
            switch (strtolower($product->name)) {
                case 'nasi goreng ayam':
                    $costPrice = (0.2 * 12000) + (1 * 2500) + (0.02 * 15000) + (0.05 * 25000) + 
                                (0.02 * 30000) + (30 * 20) + (0.15 * 35000) + (0.01 * 5000) + (5 * 100);
                    break;
                case 'nasi goreng seafood':
                    $costPrice = (0.2 * 12000) + (1 * 2500) + (0.02 * 15000) + (0.05 * 25000) + 
                                (0.02 * 30000) + (30 * 20) + (0.1 * 80000) + (0.01 * 5000) + (5 * 100);
                    break;
                case 'nasi goreng spesial':
                    $costPrice = (0.2 * 12000) + (2 * 2500) + (0.03 * 15000) + (0.05 * 25000) + 
                                (0.02 * 30000) + (40 * 20) + (0.1 * 35000) + (1 * 3000) + (0.01 * 5000) + (5 * 100);
                    break;
                case 'nasi goreng kampung':
                    $costPrice = (0.2 * 12000) + (1 * 2500) + (0.02 * 15000) + (0.05 * 25000) + 
                                (0.02 * 30000) + (25 * 20) + (0.05 * 20000) + (0.01 * 5000) + (3 * 100);
                    break;
                default:
                    $costPrice = $product->price * 0.6; // Default 60% of selling price
            }
            
            $profitMargin = $product->price > 0 ? (($product->price - $costPrice) / $product->price) * 100 : 0;
            
            $product->update([
                'cost_price' => round($costPrice),
                'profit_margin' => round($profitMargin, 2)
            ]);
        }
    }
}