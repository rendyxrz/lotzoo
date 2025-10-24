<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200 leading-tight">
            Tiket Berhasil Dibeli
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-xl mx-auto bg-white dark:bg-gray-800 p-6 rounded-lg shadow-lg text-center">
            <h3 class="text-2xl font-bold mb-4 text-green-600">🎉 Pembelian Berhasil!</h3>
            <p class="text-gray-700 dark:text-gray-300 mb-4">
                Tiket untuk acara <strong>{{ $order->event->name }}</strong> telah berhasil dibeli.
            </p>
            <p class="text-gray-600 dark:text-gray-400 mb-6">Jumlah Tiket: <strong>{{ $order->quantity }}</strong></p>

            <div class="flex justify-center space-x-4">
                <a href="{{ route('dashboard') }}"
                   class="px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700 transition">
                    Kembali ke Dashboard
                </a>

                <a href="{{ route('user.orders.download', $order->id) }}"
                   class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition">
                    📥 Download E-Ticket
                </a>
            </div>
        </div>
    </div>
</x-app-layout>