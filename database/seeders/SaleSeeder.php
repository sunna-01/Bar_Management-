<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Product;

class SaleSeeder extends Seeder
{
    public function run(): void
    {
        $sale = Sale::create([
            'invoice_number' => 'INV-2026-0001',
            'total_amount' => 1500,
            'discount' => 0,
            'final_amount' => 1500,
            'payment_method' => 'cash',
            'sale_date' => now(),
            'user_id' => 3, // caissier
            'notes' => 'Vente test',
        ]);

        $coca = Product::where('name', 'Coca-Cola')->first();
        
        SaleItem::create([
            'sale_id' => $sale->id,
            'product_id' => $coca->id,
            'quantity' => 3,
            'unit_price' => 500,
            'subtotal' => 1500,
        ]);
    }
}