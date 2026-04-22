<x-sidebar-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                <i class="fas fa-plus-circle mr-2"></i>
                Nouvelle vente
            </h2>
            <a href="{{ route('sales.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition">
                <i class="fas fa-arrow-left mr-2"></i>Retour
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        @if(session('error'))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded">
                <i class="fas fa-exclamation-circle mr-2"></i>
                {{ session('error') }}
            </div>
        @endif

        <div class="bg-white rounded-lg shadow p-6">
            <form action="{{ route('sales.store') }}" method="POST" id="sale-form">
                @csrf

                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Produits</h3>
                    <div id="products-container">
                        <div class="product-row grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Produit</label>
                                <select name="items[0][product_id]" class="product-select w-full border-gray-300 rounded-lg" required>
                                    <option value="">Sélectionner un produit</option>
                                    @foreach($products as $product)
                                        <option value="{{ $product->id }}" data-price="{{ $product->selling_price }}" data-stock="{{ $product->stock_quantity }}">
                                            {{ $product->name }} - {{ number_format($product->selling_price, 0, ',', ' ') }} FCFA (Stock: {{ $product->stock_quantity }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Quantité</label>
                                <input type="number" name="items[0][quantity]" class="quantity-input w-full border-gray-300 rounded-lg" min="1" value="1" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Sous-total</label>
                                <input type="text" class="subtotal-input w-full border-gray-300 rounded-lg bg-gray-100" readonly>
                            </div>
                        </div>
                    </div>
                    
                    <button type="button" id="add-product" class="mt-2 text-blue-600 hover:text-blue-800">
                        <i class="fas fa-plus mr-1"></i> Ajouter un produit
                    </button>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Mode de paiement</label>
                        <select name="payment_method" class="w-full border-gray-300 rounded-lg" required>
                            <option value="cash">Espèces</option>
                            <option value="card">Carte bancaire</option>
                            <option value="transfer">Virement</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Remise (FCFA)</label>
                        <input type="number" name="discount" id="discount" class="w-full border-gray-300 rounded-lg" min="0" value="0">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Notes</label>
                        <textarea name="notes" rows="2" class="w-full border-gray-300 rounded-lg"></textarea>
                    </div>
                </div>

                <div class="border-t pt-6">
                    <div class="flex justify-end space-x-4">
                        <div class="text-right">
                            <p class="text-gray-500">Total HT</p>
                            <p class="text-2xl font-bold" id="total-amount">0 FCFA</p>
                        </div>
                        <div class="text-right">
                            <p class="text-gray-500">Remise</p>
                            <p class="text-2xl font-bold" id="discount-display">0 FCFA</p>
                        </div>
                        <div class="text-right">
                            <p class="text-gray-500">Total à payer</p>
                            <p class="text-3xl font-bold text-green-600" id="final-amount">0 FCFA</p>
                        </div>
                    </div>
                </div>

                <div class="mt-6 flex justify-end">
                    <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-6 py-3 rounded-lg transition">
                        <i class="fas fa-check-circle mr-2"></i>Valider la vente
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let productIndex = 1;

        function calculateTotals() {
            let total = 0;
            document.querySelectorAll('.product-row').forEach(row => {
                const price = row.querySelector('.product-select option:checked')?.dataset.price || 0;
                const quantity = row.querySelector('.quantity-input').value || 0;
                const subtotal = price * quantity;
                row.querySelector('.subtotal-input').value = subtotal.toLocaleString() + ' FCFA';
                total += subtotal;
            });

            const discount = parseFloat(document.getElementById('discount').value) || 0;
            const finalAmount = total - discount;

            document.getElementById('total-amount').innerText = total.toLocaleString() + ' FCFA';
            document.getElementById('discount-display').innerText = discount.toLocaleString() + ' FCFA';
            document.getElementById('final-amount').innerText = finalAmount.toLocaleString() + ' FCFA';
        }

        document.getElementById('add-product').addEventListener('click', function() {
            const container = document.getElementById('products-container');
            const newRow = document.createElement('div');
            newRow.className = 'product-row grid grid-cols-1 md:grid-cols-3 gap-4 mb-4';
            newRow.innerHTML = `
                <div>
                    <select name="items[${productIndex}][product_id]" class="product-select w-full border-gray-300 rounded-lg" required>
                        <option value="">Sélectionner un produit</option>
                        @foreach($products as $product)
                            <option value="{{ $product->id }}" data-price="{{ $product->selling_price }}" data-stock="{{ $product->stock_quantity }}">
                                {{ $product->name }} - {{ number_format($product->selling_price, 0, ',', ' ') }} FCFA (Stock: {{ $product->stock_quantity }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <input type="number" name="items[${productIndex}][quantity]" class="quantity-input w-full border-gray-300 rounded-lg" min="1" value="1" required>
                </div>
                <div>
                    <input type="text" class="subtotal-input w-full border-gray-300 rounded-lg bg-gray-100" readonly>
                </div>
                <div class="md:col-span-3 text-right">
                    <button type="button" class="remove-row text-red-600 hover:text-red-800 text-sm">Supprimer</button>
                </div>
            `;
            container.appendChild(newRow);
            productIndex++;

            attachEvents();
        });

        function attachEvents() {
            document.querySelectorAll('.product-select, .quantity-input, #discount').forEach(el => {
                el.removeEventListener('change', calculateTotals);
                el.removeEventListener('input', calculateTotals);
                el.addEventListener('change', calculateTotals);
                el.addEventListener('input', calculateTotals);
            });

            document.querySelectorAll('.remove-row').forEach(btn => {
                btn.removeEventListener('click', function(e) {
                    e.target.closest('.product-row').remove();
                    calculateTotals();
                });
                btn.addEventListener('click', function(e) {
                    e.target.closest('.product-row').remove();
                    calculateTotals();
                });
            });
        }

        attachEvents();
        calculateTotals();
    </script>
</x-sidebar-layout>