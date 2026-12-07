<?php

namespace Database\Seeders;

use App\Models\Produit;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProduitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Évite de dupliquer les produits si le seeder est relancé.
        if (Produit::query()->doesntExist()) {
            Produit::factory()->count(20)->create();
        }
    }
}
