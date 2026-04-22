    <x-sidebar-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                <i class="fas fa-receipt mr-2"></i>
                Facture #{{ $sale->invoice_number }}
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('sales.pdf', $sale) }}" target="_blank" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg transition">
                    <i class="fas fa-file-pdf mr-2"></i>Télécharger PDF
                </a>
                <a href="{{ route('sales.receipt', $sale) }}" target="_blank" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg transition">
                    <i class="fas fa-receipt mr-2"></i>Ticket de caisse
                </a>
                <a href="{{ route('sales.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition">
                    <i class="fas fa-arrow-left mr-2"></i>Retour
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="border-b pb-4 mb-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-gray-500">Facture N°</p>
                        <p class="font-bold text-lg">{{ $sale->invoice_number }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-gray-500">Date</p>
                        <p class="font-bold">{{ $sale->sale_date->format('d/m/Y H:i') }}</p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-6">
                <div>
                    <p class="text-gray-500">Caissier</p>
                    <p>{{ $sale->user->name }}</p>
                </div>
                <div class="text-right">
                    <p class="text-gray-500">Mode de paiement</p>
                    <p>
                        @if($sale->payment_method == 'cash') Espèces
                        @elseif($sale->payment_method == 'card') Carte bancaire
                        @else Virement
                        @endif
                    </p>
                </div>
            </div>

            <table class="w-full mb-6">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-2 text-left">Produit</th>
                        <th class="px-4 py-2 text-right">Prix unitaire</th>
                        <th class="px-4 py-2 text-right">Quantité</th>
                        <th class="px-4 py-2 text-right">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sale->items as $item)
                    <tr>
                        <td class="px-4 py-2">{{ $item->product->name }}</td>
                        <td class="px-4 py-2 text-right">{{ number_format($item->unit_price, 0, ',', ' ') }} FCFA</td>
                        <td class="px-4 py-2 text-right">{{ $item->quantity }}</td>
                        <td class="px-4 py-2 text-right font-semibold">{{ number_format($item->subtotal, 0, ',', ' ') }} FCFA</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="border-t pt-4">
                <div class="flex justify-end">
                    <div class="w-64">
                        <div class="flex justify-between py-2">
                            <span>Total HT :</span>
                            <span class="font-semibold">{{ number_format($sale->total_amount, 0, ',', ' ') }} FCFA</span>
                        </div>
                        @if($sale->discount > 0)
                        <div class="flex justify-between py-2 text-red-600">
                            <span>Remise :</span>
                            <span>- {{ number_format($sale->discount, 0, ',', ' ') }} FCFA</span>
                        </div>
                        @endif
                        <div class="flex justify-between py-2 text-lg font-bold">
                            <span>Total à payer :</span>
                            <span class="text-green-600">{{ number_format($sale->final_amount, 0, ',', ' ') }} FCFA</span>
                        </div>
                    </div>
                </div>
            </div>

            @if($sale->notes)
            <div class="border-t pt-4 mt-4">
                <p class="text-gray-500">Notes :</p>
                <p>{{ $sale->notes }}</p>
            </div>
            @endif
        </div>
    </div>
</x-sidebar-layout>