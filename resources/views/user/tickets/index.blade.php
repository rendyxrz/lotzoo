<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200">
            Tiket Saya
        </h2>
    </x-slot>

    <div class="py-6 px-4">
        @forelse ($orders as $order)
            <div class="max-w-7xl mx-auto bg-white dark:bg-gray-800 shadow-md rounded-lg mb-6 overflow-hidden">
                <div class="flex flex-col md:flex-row">
                    <img src="{{ asset('storage/' . $order->event->image) }}" alt="Event Banner"
                        class="w-full md:w-1/3 h-48 object-cover">

                    <div class="p-4 flex-1">
                        <h3 class="text-xl font-semibold text-gray-900 dark:text-gray-100">{{ $order->event->name }}</h3>
                        <p class="text-sm text-gray-600 dark:text-gray-300 mb-1">
                            <strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($order->event->date)->format('d M Y') }}
                        </p>
                        <p class="text-sm text-gray-600 dark:text-gray-300 mb-1">
                            <strong>Lokasi:</strong> {{ $order->event->location }}
                        </p>
                        <p class="text-sm text-gray-600 dark:text-gray-300 mb-1">
                            <strong>Jumlah Tiket:</strong> {{ $order->quantity }}
                        </p>
                        <p class="text-sm text-gray-600 dark:text-gray-300 mb-2">
                            <strong>Total Harga:</strong> Rp{{ number_format($order->total_price, 0, ',', '.') }}
                        </p>

                        <a href="{{ route('user.tickets.download', $order) }}"
                           class="inline-block mt-2 px-4 py-2 bg-indigo-600 text-white text-sm rounded hover:bg-indigo-700 transition">
                            Download E-Ticket
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center text-gray-600 dark:text-gray-300">
                Belum ada tiket yang kamu beli.
            </div>
        @endforelse
    </div>
</x-app-layout>