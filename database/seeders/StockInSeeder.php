<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\StockIn;
use App\Models\Product;
use App\Models\Supplier;

class StockInSeeder extends Seeder
{
    public function run(): void
    {
        // Exemple de livraison
        $coca = Product::where('name', 'Coca-Cola')->first();
        $supplier = Supplier::where('name', 'Coca-Cola Cameroon')->first();

        StockIn::create([
            'product_id' => $coca->id,
            'supplier_id' => $supplier->id,
            'quantity' => 240, // 10 casiers de 24
            'pack_quantity' => 10,
            'unit_price' => 350,
            'total_price' => 84000,
            'entry_date' => now(),
            'notes' => 'Livraison du mois',
            'user_id' => 1,
        ]);
    }
}