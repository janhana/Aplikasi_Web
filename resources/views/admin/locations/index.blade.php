<x-app-layout>
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Master Data Lokasi / Ruangan</h1>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white p-5 rounded-lg shadow-sm border h-fit">
            <h2 class="text-base font-semibold mb-3">Tambah Lokasi</h2>
            <form action="{{ route('admin.locations.store') }}" method="POST" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Nama Ruangan / Area</label>
                    <input type="text" name="name" required class="w-full border-gray-300 rounded-md text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Lantai</label>
                    <input type="text" name="floor" class="w-full border-gray-300 rounded-md text-sm" placeholder="Contoh: Lantai 2">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Gedung</label>
                    <input type="text" name="building" class="w-full border-gray-300 rounded-md text-sm" placeholder="Contoh: Gedung Utama">
                </div>
                <button type="submit" class="w-full bg-indigo-600 text-white py-2 rounded-md text-sm hover:bg-indigo-700">Tambah</button>
            </form>
        </div>

        <div class="md:col-span-2 bg-white rounded-lg shadow-sm border overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-4 py-3 text-left">Nama</th>
                        <th class="px-4 py-3 text-left">Lantai / Gedung</th>
                        <th class="px-4 py-3 text-left">Laporan</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($locations as $loc)
                        <tr x-data="{ editing: false }">
                            <td class="px-4 py-3 font-medium">
                                <span x-show="!editing">{{ $loc->name }}</span>
                                <input x-show="editing" type="text" form="edit-loc-{{ $loc->id }}" name="name" value="{{ $loc->name }}" required class="w-full border-gray-300 rounded-md text-sm" style="display: none;">
                            </td>
                            <td class="px-4 py-3 text-gray-600">
                                <span x-show="!editing">{{ $loc->floor }} {{ $loc->building ? '- '.$loc->building : '' }}</span>
                                <div x-show="editing" class="flex space-x-2" style="display: none;">
                                    <input type="text" form="edit-loc-{{ $loc->id }}" name="floor" value="{{ $loc->floor }}" placeholder="Lantai" class="w-1/2 border-gray-300 rounded-md text-sm">
                                    <input type="text" form="edit-loc-{{ $loc->id }}" name="building" value="{{ $loc->building }}" placeholder="Gedung" class="w-1/2 border-gray-300 rounded-md text-sm">
                                </div>
                            </td>
                            <td class="px-4 py-3">{{ $loc->reports_count }}</td>
                            <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                                <form id="edit-loc-{{ $loc->id }}" action="{{ route('admin.locations.update', $loc) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PUT')
                                    <button x-show="!editing" @click="editing = true" type="button" class="text-indigo-600 hover:underline">Edit</button>
                                    <button x-show="editing" type="submit" class="text-green-600 hover:underline font-medium" style="display: none;">Simpan</button>
                                    <button x-show="editing" @click="editing = false" type="button" class="text-gray-500 hover:underline" style="display: none;">Batal</button>
                                </form>
                                <form x-show="!editing" action="{{ route('admin.locations.destroy', $loc) }}" method="POST" class="inline" onsubmit="return confirm('Hapus lokasi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
