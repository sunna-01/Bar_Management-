<x-sidebar-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                <i class="fas fa-file-invoice mr-2"></i>
                Rapport des ventes
            </h2>
            <a href="{{ route('reports.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition">
                <i class="fas fa-arrow-left mr-2"></i>Retour
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Facture</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Caissier</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Paiement</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sales as $sale)
                    <tr>
                        <td class="px-6 py-4">{{ $sale->invoice_number }}</td>
                        <td class="px-6 py-4">{{ $sale->sale_date->format('d/m/Y H:i') }}</td>
                        <td class="px-6 py-4">{{ $sale->user->name }}</td>
                        <td class="px-6 py-4 text-right font-semibold">{{ number_format($sale->final_amount, 0, ',', ' ') }} FCFA</td>
                        <td class="px-6 py-4">
                            @if($sale->payment_method == 'cash')
                                <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs">Espèces</span>
                            @elseif($sale->payment_method == 'card')
                                <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded-full text-xs">Carte</span>
                            @else
                                <span class="px-2 py-1 bg-purple-100 text-purple-800 rounded-full text-xs">Virement</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="p-4">
                {{ $sales->links() }}
            </div>
        </div>
    </div>
</x-sidebar-layout>