<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Update product image paths from products/ to assets/images/
        DB::table('products')->where('image', 'LIKE', 'products/%')->update([
            'image' => DB::raw("REPLACE(image, 'products/', 'assets/images/')")
        ]);
    }

    public function down(): void
    {
        // Revert back to products/ path
        DB::table('products')->where('image', 'LIKE', 'assets/images/%')->update([
            'image' => DB::raw("REPLACE(image, 'assets/images/', 'products/')")
        ]);
    }
};