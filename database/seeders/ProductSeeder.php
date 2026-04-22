<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Récupérer les IDs des fournisseurs et conditionnements
        $cocaColaId = DB::table('suppliers')->where('name', 'Coca-Cola Cameroon')->first()->id;
        $castelId = DB::table('suppliers')->where('name', 'Castel Cameroon')->first()->id;
        $sabcId = DB::table('suppliers')->where('name', 'Distributions SABC')->first()->id;
        $emcId = DB::table('suppliers')->where('name', 'Eaux Minérales du Cameroun')->first()->id;

        $casierId = DB::table('packagings')->where('name', 'Casier')->first()->id;
        $bouteilleId = DB::table('packagings')->where('name', 'Bouteille')->first()->id;
        $canetteId = DB::table('packagings')->where('name', 'Canette')->first()->id;

        DB::table('products')->insert([
            [
                'name' => 'Coca-Cola',
                'category' => 'Sucrerie',
                'packaging_id' => $bouteilleId,
                'volume' => 33,
                'volume_unit' => 'cl',
                'purchase_price' => 350,
                'selling_price' => 500,
                'supplier_id' => $cocaColaId,
                'stock_quantity' => 240, // 10 casiers de 24
                'alert_threshold' => 48, // 2 casiers
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Fanta Orange',
                'category' => 'Sucrerie',
                'packaging_id' => $bouteilleId,
                'volume' => 33,
                'volume_unit' => 'cl',
                'purchase_price' => 350,
                'selling_price' => 500,
                'supplier_id' => $cocaColaId,
                'stock_quantity' => 144, // 6 casiers
                'alert_threshold' => 48,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Sprite',
                'category' => 'Sucrerie',
                'packaging_id' => $bouteilleId,
                'volume' => 33,
                'volume_unit' => 'cl',
                'purchase_price' => 350,
                'selling_price' => 500,
                'supplier_id' => $cocaColaId,
                'stock_quantity' => 96, // 4 casiers
                'alert_threshold' => 48,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Beaufort Lager',
                'category' => 'Bière',
                'packaging_id' => $bouteilleId,
                'volume' => 65,
                'volume_unit' => 'cl',
                'purchase_price' => 450,
                'selling_price' => 700,
                'supplier_id' => $castelId,
                'stock_quantity' => 168, // 7 casiers
                'alert_threshold' => 48,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => '33 Export',
                'category' => 'Bière',
                'packaging_id' => $bouteilleId,
                'volume' => 33,
                'volume_unit' => 'cl',
                'purchase_price' => 400,
                'selling_price' => 600,
                'supplier_id' => $sabcId,
                'stock_quantity' => 120, // 5 casiers
                'alert_threshold' => 48,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Mutzig',
                'category' => 'Bière',
                'packaging_id' => $bouteilleId,
                'volume' => 65,
                'volume_unit' => 'cl',
                'purchase_price' => 450,
                'selling_price' => 700,
                'supplier_id' => $castelId,
                'stock_quantity' => 96, // 4 casiers
                'alert_threshold' => 48,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Eau Minérale Tangui',
                'category' => 'Eau',
                'packaging_id' => $bouteilleId,
                'volume' => 150,
                'volume_unit' => 'cl',
                'purchase_price' => 200,
                'selling_price' => 350,
                'supplier_id' => $emcId,
                'stock_quantity' => 72, // 3 casiers
                'alert_threshold' => 24, // 1 casier
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Red Bull',
                'category' => 'Énergisant',
                'packaging_id' => $canetteId,
                'volume' => 25,
                'volume_unit' => 'cl',
                'purchase_price' => 600,
                'selling_price' => 1000,
                'supplier_id' => $sabcId,
                'stock_quantity' => 1, // 48 canettes
                'alert_threshold' => 24,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Coca-Cola Zero',
                'category' => 'Sucrerie',
                'packaging_id' => $canetteId,
                'volume' => 33,
                'volume_unit' => 'cl',
                'purchase_price' => 300,
                'selling_price' => 500,
                'supplier_id' => $cocaColaId,
                'stock_quantity' => 60,
                'alert_threshold' => 24,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}