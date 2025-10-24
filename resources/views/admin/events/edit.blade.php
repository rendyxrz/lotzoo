<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Edit Event
        </h2>
    </x-slot>

    <div class="py-6 max-w-xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
            <form action="{{ route('admin.events.update', $event) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label for="name" class="block font-medium text-gray-700">Nama Event</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $event->name) }}"
                        class="mt-1 block w-full rounded-md border-gray-30 @error('name') @enderror" required>
                    @error('name')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="date" class="block font-medium text-gray-700">Tanggal</label>
                    <input type="date" name="date" id="date" value="{{ old('date', $event->date) }}"
                        class="mt-1 block w-full rounded-md border-gray-30 @error('date') @enderror" required>
                    @error('date')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="location" class="block font-medium text-gray-700">Lokasi</label>
                    <input type="text" name="location" id="location" value="{{ old('location', $event->location) }}"
                        class="mt-1 block w-full rounded-md border-gray-30 @error('location') @enderror" required>
                    @error('location')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="description" class="block font-medium text-gray-700">Deskripsi</label>
                    <textarea name="description" id="description" rows="3"
                        class="mt-1 block w-full rounded-md border-gray-30 @error('description') @enderror" required>{{ old('description', $event->description) }}</textarea>
                    @error('description')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="ticket_price" class="block font-medium text-gray-700">Harga Tiket</label>
                    <input type="number" name="ticket_price" id="ticket_price" min="0"
                        value="{{ old('ticket_price', $event->ticket_price) }}"
                        class="mt-1 block w-full rounded-md border-gray-30 @error('ticket_price') @enderror" required>
                    @error('ticket_price')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="quota" class="block font-medium text-gray-700">Kuota</label>
                    <input type="number" name="quota" id="quota" min="1"
                        value="{{ old('quota', $event->quota) }}"
                        class="mt-1 block w-full rounded-md border-gray-30 @error('quota') @enderror" required>
                    @error('quota')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="image" class="block font-medium text-gray-700">Ganti Gambar (Opsional)</label>
                    <input type="file" name="image" id="image"
                        class="mt-1 block w-full rounded-md border-gray-300 @error('image') @enderror" accept="image/*">
                    @error('image')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end">
                    <a href="{{ route('admin.events.index') }}"
                        class="mr-4 px-4 py-2 rounded bg-gray-300 hover:bg-gray-400">Batal</a>
                    <button type="submit"
                        class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>