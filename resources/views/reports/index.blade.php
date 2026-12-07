<x-app-layout>
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">
            {{ auth()->user()->isKaryawan() ? 'Laporan Saya' : 'Daftar Semua Laporan' }}
        </h1>
        @if(auth()->user()->isKaryawan())
            <a href="{{ route('reports.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-indigo-700">
                + Buat Laporan
            </a>
        @endif
    </div>

    <form method="GET" action="{{ route('reports.index') }}" class="bg-white p-4 rounded-lg shadow-sm border mb-6 grid grid-cols-1 md:grid-cols-6 gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari tiket / judul..." class="border-gray-300 rounded-md text-sm">
        <select name="status" class="border-gray-300 rounded-md text-sm">
            <option value="">Semua Status</option>
            @foreach(['menunggu', 'diverifikasi', 'diproses', 'selesai', 'ditolak'] as $st)
                <option value="{{ $st }}" @selected(request('status') === $st)>{{ ucfirst($st) }}</option>
            @endforeach
        </select>
        <select name="priority" class="border-gray-300 rounded-md text-sm">
            <option value="">Semua Prioritas</option>
            @foreach(['rendah', 'sedang', 'tinggi', 'darurat', 'selesai'] as $pr)
                <option value="{{ $pr }}" @selected(request('priority') === $pr)>{{ ucfirst($pr) }}</option>
            @endforeach
        </select>
        <select name="category_id" class="border-gray-300 rounded-md text-sm">
            <option value="">Semua Kategori</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" @selected(request('category_id') == $cat->id)>{{ $cat->name }}</option>
            @endforeach
        </select>
        <input type="date" name="date" value="{{ request('date') }}" class="border-gray-300 rounded-md text-sm">
        <div class="flex space-x-2">
            <button type="submit" class="bg-gray-800 text-white px-4 py-2 rounded-md text-sm w-full hover:bg-gray-900">Filter</button>
            <a href="{{ route('reports.index') }}" class="bg-gray-200 text-gray-700 px-3 py-2 rounded-md text-sm hover:bg-gray-300">Reset</a>
        </div>
    </form>

    <div class="bg-white rounded-lg shadow-sm border overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50 text-gray-600">
                <tr>
                    <th class="px-4 py-3 text-left">Tiket</th>
                    <th class="px-4 py-3 text-left">Judul</th>
                    <th class="px-4 py-3 text-left">Kategori & Lokasi</th>
                    @if(!auth()->user()->isKaryawan())
                        <th class="px-4 py-3 text-left">Pelapor</th>
                    @endif
                    <th class="px-4 py-3 text-left">Prioritas</th>
                    <th class="px-4 py-3 text-left">Status</th>
                    <th class="px-4 py-3 text-left">Tanggal</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($reports as $report)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 font-mono text-xs">{{ $report->ticket_number }}</td>
                        <td class="px-4 py-3 font-medium">{{ $report->title }}</td>
                        <td class="px-4 py-3 text-gray-600">
                            <div>{{ $report->category->name }}</div>
                            <div class="text-xs text-gray-400">{{ $report->location->name }}</div>
                        </td>
                        @if(!auth()->user()->isKaryawan())
                            <td class="px-4 py-3">{{ $report->user->name }}</td>
                        @endif
                        <td class="px-4 py-3"><span class="px-2 py-0.5 rounded text-xs {{ $report->priorityBadge() }}">{{ ucfirst($report->priority) }}</span></td>
                        <td class="px-4 py-3"><span class="px-2 py-0.5 rounded text-xs {{ $report->statusBadge() }}">{{ ucfirst($report->status) }}</span></td>
                        <td class="px-4 py-3 text-gray-500 text-xs">{{ $report->created_at->format('d/m/Y H:i') }}</td>
                        <td class="px-4 py-3 text-right space-x-2">
                            <a href="{{ route('reports.show', $report) }}" class="text-indigo-600 hover:underline font-medium">Detail</a>
                            @if(auth()->user()->isKaryawan() && auth()->id() === $report->user_id && $report->status === 'menunggu')
                                <a href="{{ route('reports.edit', $report) }}" class="text-yellow-600 hover:underline font-medium">Edit</a>
                            @endif
                            @if(auth()->user()->isAdmin() || (auth()->user()->isKaryawan() && auth()->id() === $report->user_id && $report->status === 'menunggu'))
                                <form action="{{ route('reports.destroy', $report) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus laporan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline font-medium">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-8 text-center text-gray-500">Belum ada data laporan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $reports->links() }}
    </div>
</x-app-layout>
