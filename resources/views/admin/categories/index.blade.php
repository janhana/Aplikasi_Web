<x-app-layout>
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Master Data Kategori Kerusakan</h1>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white p-5 rounded-lg shadow-sm border h-fit">
            <h2 class="text-base font-semibold mb-3">Tambah Kategori</h2>
            <form action="{{ route('admin.categories.store') }}" method="POST" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Nama Kategori</label>
                    <input type="text" name="name" required class="w-full border-gray-300 rounded-md text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Keterangan</label>
                    <input type="text" name="description" class="w-full border-gray-300 rounded-md text-sm">
                </div>
                <button type="submit" class="w-full bg-indigo-600 text-white py-2 rounded-md text-sm hover:bg-indigo-700">Tambah</button>
            </form>
        </div>

        <div class="md:col-span-2 bg-white rounded-lg shadow-sm border overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-4 py-3 text-left">Nama</th>
                        <th class="px-4 py-3 text-left">Keterangan</th>
                        <th class="px-4 py-3 text-left">Laporan</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($categories as $cat)
                        <tr x-data="{ editing: false }">
                            <td class="px-4 py-3 font-medium">
                                <span x-show="!editing">{{ $cat->name }}</span>
                                <input x-show="editing" type="text" form="edit-cat-{{ $cat->id }}" name="name" value="{{ $cat->name }}" required class="w-full border-gray-300 rounded-md text-sm" style="display: none;">
                            </td>
                            <td class="px-4 py-3 text-gray-600">
                                <span x-show="!editing">{{ $cat->description }}</span>
                                <input x-show="editing" type="text" form="edit-cat-{{ $cat->id }}" name="description" value="{{ $cat->description }}" class="w-full border-gray-300 rounded-md text-sm" style="display: none;">
                            </td>
                            <td class="px-4 py-3">{{ $cat->reports_count }}</td>
                            <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                                <form id="edit-cat-{{ $cat->id }}" action="{{ route('admin.categories.update', $cat) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PUT')
                                    <button x-show="!editing" @click="editing = true" type="button" class="text-indigo-600 hover:underline">Edit</button>
                                    <button x-show="editing" type="submit" class="text-green-600 hover:underline font-medium" style="display: none;">Simpan</button>
                                    <button x-show="editing" @click="editing = false" type="button" class="text-gray-500 hover:underline" style="display: none;">Batal</button>
                                </form>
                                <form x-show="!editing" action="{{ route('admin.categories.destroy', $cat) }}" method="POST" class="inline" onsubmit="return confirm('Hapus kategori ini?')">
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
