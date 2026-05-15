<x-sidebar-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                <i class="fas fa-bell mr-2"></i>
                Notifications
            </h2>
            <div class="flex space-x-2">
                @if($notifications->where('is_read', false)->count() > 0)
                <form action="{{ route('notifications.mark-all-read') }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition">
                        <i class="fas fa-check-double mr-2"></i>Tout marquer comme lu
                    </button>
                </form>
                @endif
                @if($notifications->count() > 0)
                <form action="{{ route('notifications.destroy-all') }}" method="POST" onsubmit="return confirm('Supprimer toutes les notifications ?')">
                    @csrf
                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg transition">
                        <i class="fas fa-trash-alt mr-2"></i>Tout supprimer
                    </button>
                </form>
                @endif  

                <a href="{{ route('notifications.sync') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg transition">
                    <i class="fas fa-sync-alt mr-2"></i>Synchroniser les stocks
                </a>
            </div>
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
            @if($notifications->count() > 0)
                @foreach($notifications as $notification)
                <div class="border-b border-gray-200 hover:bg-gray-50 transition {{ $notification->is_read ? '' : 'bg-blue-50' }}">
                    <div class="p-4 flex items-start justify-between">
                        <div class="flex-1">
                            <div class="flex items-center">
                                @if(!$notification->is_read)
                                    <span class="w-2 h-2 bg-blue-600 rounded-full mr-2"></span>
                                @endif
                                @if($notification->type == 'stock_alert')
                                    <i class="fas fa-exclamation-triangle text-orange-500 mr-2"></i>
                                @else
                                    <i class="fas fa-bell text-gray-500 mr-2"></i>
                                @endif
                                <h3 class="font-semibold text-gray-800">{{ $notification->title }}</h3>
                                <span class="text-xs text-gray-500 ml-3">{{ $notification->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="text-gray-600 mt-1">{{ $notification->message }}</p>
                            @if($notification->link)
                                <a href="{{ $notification->link }}" class="text-blue-600 text-sm hover:underline mt-2 inline-block">
                                    <i class="fas fa-arrow-right mr-1"></i>Voir les détails
                                </a>
                            @endif
                        </div>
                        <div class="flex space-x-2 ml-4">
                            @if(!$notification->is_read)
                            <form action="{{ route('notifications.mark-read', $notification) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="text-gray-400 hover:text-gray-600" title="Marquer comme lu">
                                    <i class="fas fa-check"></i>
                                </button>
                            </form>
                            @endif
                            <form action="{{ route('notifications.destroy', $notification) }}" method="POST" onsubmit="return confirm('Supprimer cette notification ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-400 hover:text-red-600" title="Supprimer">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @endforeach
                
                <div class="p-4">
                    {{ $notifications->links() }}
                </div>
            @else
                <div class="text-center py-12">
                    <i class="fas fa-bell-slash text-5xl text-gray-300 mb-4"></i>
                    <p class="text-gray-500">Aucune notification</p>
                </div>
            @endif
        </div>
    </div>
</x-sidebar-layout>