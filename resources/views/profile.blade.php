<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            <i class="fas fa-user mr-2"></i>
            Mon profil
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex items-center space-x-4 mb-6">
                        <div class="bg-blue-100 rounded-full p-4">
                            <i class="fas fa-user-circle text-4xl text-blue-600"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold">{{ Auth::user()->name }}</h3>
                            <p class="text-gray-500">{{ Auth::user()->role == 'admin' ? 'Administrateur' : (Auth::user()->role == 'gerant' ? 'Gérant' : 'Caissier') }}</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Nom complet</label>
                            <p class="mt-1 text-gray-900 bg-gray-50 p-2 rounded">{{ Auth::user()->name }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Email</label>
                            <p class="mt-1 text-gray-900 bg-gray-50 p-2 rounded">{{ Auth::user()->email }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Téléphone</label>
                            <p class="mt-1 text-gray-900 bg-gray-50 p-2 rounded">{{ Auth::user()->phone ?? 'Non renseigné' }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Adresse</label>
                            <p class="mt-1 text-gray-900 bg-gray-50 p-2 rounded">{{ Auth::user()->address ?? 'Non renseignée' }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Rôle</label>
                            <p class="mt-1 text-gray-900 bg-gray-50 p-2 rounded">
                                @if(Auth::user()->role == 'admin')
                                    <span class="px-2 py-1 bg-red-100 text-red-800 rounded-full text-xs">Administrateur</span>
                                @elseif(Auth::user()->role == 'gerant')
                                    <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded-full text-xs">Gérant</span>
                                @else
                                    <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs">Caissier</span>
                                @endif
                            </p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Date d'inscription</label>
                            <p class="mt-1 text-gray-900 bg-gray-50 p-2 rounded">{{ Auth::user()->created_at->format('d/m/Y') }}</p>
                        </div>
                    </div>

                    <div class="mt-6 pt-4 border-t border-gray-200">
                        <a href="{{ route('dashboard') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition">
                            <i class="fas fa-arrow-left mr-2"></i>Retour au tableau de bord
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>