<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h2 class="text-2xl font-bold mb-6">Mes Notifications</h2>
                    
                    @if($notifications->count() > 0)
                        <div class="space-y-4">
                            @foreach($notifications as $notification)
                                <div class="border rounded-lg p-4 {{ $notification->read_at ? 'bg-gray-50' : 'bg-blue-50' }}">
                                    <div class="flex justify-between items-start">
                                        <div>
                                            <p class="font-medium">{{ $notification->data['message'] ?? 'Notification' }}</p>
                                            <p class="text-sm text-gray-500">{{ $notification->created_at->diffForHumans() }}</p>
                                        </div>
                                        @if(!$notification->read_at)
                                            <form action="{{ route('notifications.read', $notification->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="text-blue-600 text-sm">Marquer comme lu</button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        {{ $notifications->links() }}
                    @else
                        <p class="text-gray-500">Aucune notification.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>