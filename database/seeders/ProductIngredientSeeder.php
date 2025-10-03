<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Ingredient;
use Illuminate\Database\Seeder;

class ProductIngredientSeeder extends Seeder
{
    public function run(): void
    {
        $beras = Ingredient::where('name', 'Beras')->first();
        $telur = Ingredient::where('name', 'Telur Ayam')->first();
        $minyak = Ingredient::where('name', 'Minyak Goreng')->first();
        $bawangMerah = Ingredient::where('name', 'Bawang Merah')->first();
        $bawangPutih = Ingredient::where('name', 'Bawang Putih')->first();
        $kecap = Ingredient::where('name', 'Kecap Manis')->first();
        $ayam = Ingredient::where('name', 'Ayam Fillet')->first();
        $udang = Ingredient::where('name', 'Udang')->first();
        $sosis = Ingredient::where('name', 'Sosis')->first();
        $cabai = Ingredient::where('name', 'Cabai Merah')->first();
        $garam = Ingredient::where('name', 'Garam')->first();
        $merica = Ingredient::where('name', 'Merica Bubuk')->first();

        // Nasi Goreng Ayam
        $nasiAyam = Product::where('name', 'like', '%Ayam%')->first();
        if ($nasiAyam) {
            $nasiAyam->ingredients()->attach([
                $beras->id => ['quantity_needed' => 0.2],      // 200g beras
                $telur->id => ['quantity_needed' => 1],        // 1 butir telur
                $minyak->id => ['quantity_needed' => 0.02],    // 20ml minyak
                $bawangMerah->id => ['quantity_needed' => 0.05], // 50g bawang merah
                $bawangPutih->id => ['quantity_needed' => 0.02], // 20g bawang putih
                $kecap->id => ['quantity_needed' => 30],       // 30ml kecap
                $ayam->id => ['quantity_needed' => 0.15],      // 150g ayam
                $garam->id => ['quantity_needed' => 0.01],     // 10g garam
                $merica->id => ['quantity_needed' => 5],       // 5g merica
            ]);
        }

        // Nasi Goreng Seafood
        $nasiSeafood = Product::where('name', 'like', '%Seafood%')->first();
        if ($nasiSeafood) {
            $nasiSeafood->ingredients()->attach([
                $beras->id => ['quantity_needed' => 0.2],
                $telur->id => ['quantity_needed' => 1],
                $minyak->id => ['quantity_needed' => 0.02],
                $bawangMerah->id => ['quantity_needed' => 0.05],
                $bawangPutih->id => ['quantity_needed' => 0.02],
                $kecap->id => ['quantity_needed' => 30],
                $udang->id => ['quantity_needed' => 0.1],      // 100g udang
                $garam->id => ['quantity_needed' => 0.01],
                $merica->id => ['quantity_needed' => 5],
            ]);
        }

        // Nasi Goreng Spesial
        $nasiSpesial = Product::where('name', 'like', '%Spesial%')->first();
        if ($nasiSpesial) {
            $nasiSpesial->ingredients()->attach([
                $beras->id => ['quantity_needed' => 0.2],
                $telur->id => ['quantity_needed' => 2],        // 2 butir telur
                $minyak->id => ['quantity_needed' => 0.03],    // 30ml minyak
                $bawangMerah->id => ['quantity_needed' => 0.05],
                $bawangPutih->id => ['quantity_needed' => 0.02],
                $kecap->id => ['quantity_needed' => 40],       // 40ml kecap
                $ayam->id => ['quantity_needed' => 0.1],       // 100g ayam
                $sosis->id => ['quantity_needed' => 1],        // 1 pcs sosis
                $garam->id => ['quantity_needed' => 0.01],
                $merica->id => ['quantity_needed' => 5],
            ]);
        }

        // Nasi Goreng Kampung
        $nasiKampung = Product::where('name', 'like', '%Kampung%')->first();
        if ($nasiKampung) {
            $nasiKampung->ingredients()->attach([
                $beras->id => ['quantity_needed' => 0.2],
                $telur->id => ['quantity_needed' => 1],
                $minyak->id => ['quantity_needed' => 0.02],
                $bawangMerah->id => ['quantity_needed' => 0.05],
                $bawangPutih->id => ['quantity_needed' => 0.02],
                $kecap->id => ['quantity_needed' => 25],       // 25ml kecap
                $cabai->id => ['quantity_needed' => 0.05],     // 50g cabai
                $garam->id => ['quantity_needed' => 0.01],
                $merica->id => ['quantity_needed' => 3],       // 3g merica
            ]);
        }
    }
}