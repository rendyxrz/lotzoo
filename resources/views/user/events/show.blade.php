<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $event->name }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-md rounded-2xl overflow-hidden">
                @if ($event->image)
                    <img src="{{ asset('storage/' . $event->image) }}" alt="{{ $event->name }}"
                        class="w-full h-40 object-cover">
                @else
                    <div class="w-full h-40 bg-gray-300 flex items-center justify-center text-gray-600 text-sm">
                        No Image
                    </div>
                @endif

                <div class="p-6 space-y-4">
                    <h1 class="text-2xl font-bold text-gray-900">{{ $event->name }}</h1>

                    <div class="flex items-center justify-between text-gray-600 text-sm">
                        <div class="flex items-center gap-2">
                            <i class="fas fa-calendar-alt"></i>
                            <span>{{ \Carbon\Carbon::parse($event->date)->format('d F Y') }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="fas fa-map-marker-alt"></i>
                            <span>{{ $event->location }}</span>
                        </div>
                    </div>

                    <div class="border-t border-b py-4 border-gray-200">
                        <p class="text-gray-700 text-base leading-relaxed">
                            {{ $event->description }}
                        </p>
                    </div>

                    <div class="flex justify-between text-lg font-semibold text-gray-800 mt-4">
                        <div>
                            <span>🎟 Tiket:</span>
                            <span
                                class="text-green-600">Rp{{ number_format($event->ticket_price, 0, ',', '.') }}</span>
                        </div>
                        <div>
                            <span>🧍 Kuota:</span>
                            <span>{{ $event->quota }}</span>
                        </div>
                    </div>

                    <div class="mt-8 bg-gray-100 p-6 rounded-xl shadow-md">
                        <form action="{{ route('user.orders.store') }}" method="POST" class="w-full">
                            @csrf
                            <input type="hidden" name="event_id" value="{{ $event->id }}">

                            <div class="grid grid-cols-2 sm:grid-cols-2 gap-4 items-end">
                                <div>
                                    <label for="quantity"
                                        class="block text-sm font-medium text-gray-800 mb-2">
                                        Jumlah Tiket
                                    </label>
                                    <input type="number" name="quantity" id="quantity" min="1"
                                        max="{{ $event->quota }}" value="1" required
                                        class="w-full px-4 py-2 rounded-md border border-gray-300 focus:ring focus:ring-green-300 focus:outline-none">
                                    <p class="text-xs text-gray-500 mt-1 ">
                                        Maksimal {{ $event->quota }} tiket tersedia
                                    </p>
                                </div>

                                <div class="flex sm:justify-end">
                                    <button type="submit"
                                        class="w-full sm:w-auto bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-md transition-all duration-200 text-sm font-semibold">
                                        🎟️ Beli Tiket Sekarang
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>