<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Event List') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-3 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @forelse ($events as $event)
                    <a href="{{ route('user.events.show', $event->id) }}" class="block group">
                        <div class="bg-white shadow-md hover:shadow-xl transition-shadow duration-300 rounded-2xl overflow-hidden flex flex-col h-full">
                            @if ($event->image)
                                <img src="{{ asset('storage/' . $event->image) }}" alt="{{ $event->name }}"
                                     class="w-full h-40 object-cover group-hover:scale-105 transition-transform duration-300">
                            @else
                                <div class="w-full h-40 bg-gray-300 flex items-center justify-center text-gray-600 text-sm">
                                    No Image
                                </div>
                            @endif

                            <div class="p-4 flex flex-col flex-grow">
                                <h3 class="text-lg font-semibold mb-2 text-gray-900">
                                    {{ $event->name }}
                                </h3>

                                <div class="flex justify-between text-sm text-gray-600 mb-1">
                                    <span><i class="fas fa-calendar-alt mr-1"></i>{{ \Carbon\Carbon::parse($event->date)->format('d M Y') }}</span>
                                    <span><i class="fas fa-map-marker-alt mr-1"></i>{{ $event->location }}</span>
                                </div>

                                <p class="text-sm text-gray-600 mb-3 line-clamp-2">
                                    {{ Str::limit($event->description, 100) }}
                                </p>

                                <div class="flex justify-between mt-auto pt-2 border-t border-gray-200 text-sm text-gray-800 font-medium">
                                    <span>🎟 Rp{{ number_format($event->ticket_price, 0, ',', '.') }}</span>
                                    <span>🧍 {{ $event->quota }} Kuota</span>
                                </div>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="col-span-full text-center text-gray-600">
                        No events available.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>