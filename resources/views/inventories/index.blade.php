<x-sidebar-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                <i class="fas fa-clipboard-list mr-2"></i>
                Historique des inventaires
            </h2>
            <a href="{{ route('inventories.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg transition">
                <i class="fas fa-plus mr-2"></i>Nouvel inventaire
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded">
                <i class="fas fa-check-circle mr-2"></i>
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-lg shadow overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Réalisé par</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Produits comptés</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Écarts</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($inventories as $inventory)
                    <tr>
                        <td class="px-6 py-4 text-gray-500">{{ $inventory->inventory_date->format('d/m/Y H:i') }}</td>
                        <td class="px-6 py-4 text-gray-500">{{ $inventory->user->name }}</td>
                        <td class="px-6 py-4 text-gray-500">{{ $inventory->items->count() }}</td>
                        <td class="px-6 py-4">
                            @php
                                $diff = $inventory->items->sum('difference');
                            @endphp
                            @if($diff == 0)
                                <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs">
                                    <i class="fas fa-check mr-1"></i>Aucun
                                </span>
                            @else
                                <span class="px-2 py-1 bg-red-100 text-red-800 rounded-full text-xs">
                                    <i class="fas fa-exclamation-triangle mr-1"></i>{{ abs($diff) }} unités
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right space-x-2">
                            <a href="{{ route('inventories.show', $inventory) }}" class="text-blue-600 hover:text-blue-800">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('inventories.pdf', $inventory) }}" target="_blank" class="text-red-600 hover:text-red-800">
                                <i class="fas fa-file-pdf"></i>
                            </a>
                            @can('delete inventories')
                                @if(auth()->user()->hasRole('admin'))
                                <form action="{{ route('inventories.destroy', $inventory) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800" onclick="return confirm('Supprimer cet inventaire ? Cette action est irréversible.')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                                @endif
                            @endcan
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="p-4">
                {{ $inventories->links() }}
            </div>
        </div>
    </div>
</x-sidebar-layout>