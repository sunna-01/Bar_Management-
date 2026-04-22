<?php

namespace App\Exports;

use App\Models\Sale;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class SalesExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Sale::with('user')->orderBy('sale_date', 'desc')->get();
    }
    
    public function headings(): array
    {
        return [
            'Facture N°',
            'Date',
            'Caissier',
            'Total HT',
            'Remise',
            'Total TTC',
            'Paiement',
            'Notes'
        ];
    }
    
    public function map($sale): array
    {
        return [
            $sale->invoice_number,
            $sale->sale_date->format('d/m/Y H:i'),
            $sale->user->name,
            number_format($sale->total_amount, 0, ',', ' '),
            number_format($sale->discount, 0, ',', ' '),
            number_format($sale->final_amount, 0, ',', ' '),
            $sale->payment_method == 'cash' ? 'Espèces' : ($sale->payment_method == 'card' ? 'Carte' : 'Virement'),
            $sale->notes ?? '-'
        ];
    }
}