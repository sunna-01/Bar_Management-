<?php

namespace App\Exports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class StockExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Product::with(['supplier', 'packaging'])->orderBy('name')->get();
    }
    
    public function headings(): array
    {
        return [
            'Produit',
            'Catégorie',
            'Conditionnement',
            'Prix vente',
            'Stock',
            'Valeur stock',
            'Fournisseur',
            'Statut'
        ];
    }
    
    public function map($product): array
    {
        return [
            $product->name,
            $product->category ?? '-',
            $product->packaging->name ?? '-',
            number_format($product->selling_price, 0, ',', ' ') . ' FCFA',
            $product->stock_quantity,
            number_format($product->stock_quantity * $product->selling_price, 0, ',', ' ') . ' FCFA',
            $product->supplier->name ?? '-',
            $product->stock_quantity <= $product->alert_threshold ? 'Stock bas' : 'Disponible'
        ];
    }
}