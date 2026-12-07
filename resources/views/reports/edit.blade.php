<x-app-layout>
    <div class="max-w-2xl mx-auto bg-white p-6 rounded-lg shadow-sm border">
        <h1 class="text-xl font-bold text-gray-800 mb-5">Edit Laporan: {{ $report->ticket_number }}</h1>

        <form action="{{ route('reports.update', $report) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Judul Kerusakan</label>
                <input type="text" name="title" value="{{ old('title', $report->title) }}" required class="w-full border-gray-300 rounded-md text-sm">
                @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                    <select name="category_id" required class="w-full border-gray-300 rounded-md text-sm">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" @selected(old('category_id', $report->category_id) == $cat->id)>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Lokasi / Ruangan</label>
                    <select name="location_id" required class="w-full border-gray-300 rounded-md text-sm">
                        @foreach($locations as $loc)
                            <option value="{{ $loc->id }}" @selected(old('location_id', $report->location_id) == $loc->id)>{{ $loc->name }} ({{ $loc->floor }})</option>
                        @endforeach
                    </select>
                    @error('location_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Kerusakan</label>
                <textarea name="description" rows="4" required class="w-full border-gray-300 rounded-md text-sm">{{ old('description', $report->description) }}</textarea>
                @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Ganti Foto Bukti (Opsional, JPG/PNG, Maks 2 MB)</label>
                <input type="file" name="photo_before" accept="image/jpeg,image/png" class="w-full text-sm text-gray-500">
                @error('photo_before') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex justify-end space-x-3 pt-4">
                <a href="{{ route('reports.show', $report) }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md text-sm hover:bg-gray-300">Batal</a>
                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md text-sm font-medium hover:bg-indigo-700">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</x-app-layout>
