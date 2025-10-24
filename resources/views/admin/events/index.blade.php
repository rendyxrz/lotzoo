<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800  leading-tight">
            Daftar Event
        </h2>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8">

        @if (session('success'))
            <div class="mb-4 p-4 bg-green-100 text-green-800 rounded border border-green-300">
                {{ session('success') }}
            </div>
        @endif

        <a href="{{ route('admin.events.create') }}"
            class="mb-4 inline-block bg-blue-600 text-white px-5 py-2 rounded hover:bg-blue-700 transition duration-300">
            + Tambah Event 
        </a>

        <div class="bg-white  overflow-hidden shadow-sm sm:rounded-lg p-6">
            <table
                class="table-auto w-full text-left text-sm border-collapse border border-gray-200 ">
                <thead>
                    <tr class="bg-gray-200  text-gray-700 ">
                        <th class="border border-gray-300 px-4 py-2">Nama</th>
                        <th class="border border-gray-300 px-4 py-2">Tanggal</th>
                        <th class="border border-gray-300 px-4 py-2">Lokasi</th>
                        <th class="border border-gray-300 px-4 py-2">Harga Tiket</th>
                        <th class="border border-gray-300 px-4 py-2">Kuota</th>
                        <th class="border px-4 py-2">Gambar</th>
                        <th class="border border-gray-300 px-4 py-2">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($events as $event)
                        <tr class="odd:bg-white even:bg-gray-50">
                            <td class="border border-gray-300 px-4 py-2">{{ $event->name }}</td>
                            <td class="border border-gray-300 px-4 py-2">{{ $event->date }}</td>
                            <td class="border border-gray-300 px-4 py-2">{{ $event->location }}</td>
                            <td class="border border-gray-300 px-4 py-2">
                                Rp{{ number_format($event->ticket_price, 0, ',', '.') }}</td>
                            <td class="border border-gray-300 px-4 py-2">{{ $event->quota }}</td>
                            <td class="border px-4 py-2">
                                @if ($event->image)
                                    <img src="{{ asset('storage/' . $event->image) }}"
                                        class="w-16 h-16 object-cover rounded" alt="Gambar Event">
                                @else
                                    Tidak Ada
                                @endif
                            </td>

                            <td class="border border-gray-300 px-4 py-2 flex gap-4">
                                <a href="{{ route('admin.events.edit', $event) }}"
                                    class="text-yellow-600 hover:underline transition">Edit</a>
                                <form action="{{ route('admin.events.destroy', $event) }}" method="POST"
                                    onsubmit="return confirm('Yakin ingin hapus event ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="text-red-600 hover:underline transition">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center p-4 text-gray-500 ">Tidak ada data
                                event</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>