<x-app-layout>
    <div class="mb-4 flex justify-between items-center">
        <a href="{{ route('reports.index') }}" class="text-sm text-indigo-600 hover:underline">&larr; Kembali ke Daftar Laporan</a>
        <div class="flex space-x-2">
            @if(auth()->user()->isKaryawan() && auth()->id() === $report->user_id && $report->status === 'menunggu')
                <a href="{{ route('reports.edit', $report) }}" class="px-3 py-1.5 bg-yellow-500 text-white rounded-md text-xs font-medium hover:bg-yellow-600">
                    Edit Laporan
                </a>
            @endif
            @if(auth()->user()->isAdmin() || (auth()->user()->isKaryawan() && auth()->id() === $report->user_id && $report->status === 'menunggu'))
                <form action="{{ route('reports.destroy', $report) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus laporan ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-3 py-1.5 bg-red-600 text-white rounded-md text-xs font-medium hover:bg-red-700">
                        Hapus Laporan
                    </button>
                </form>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white p-6 rounded-lg shadow-sm border">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <span class="text-xs font-mono text-gray-500">{{ $report->ticket_number }}</span>
                        <h1 class="text-2xl font-bold text-gray-800">{{ $report->title }}</h1>
                    </div>
                    <div class="flex space-x-2">
                        <span class="px-2.5 py-1 rounded text-xs {{ $report->priorityBadge() }}">Prioritas: {{ ucfirst($report->priority) }}</span>
                        <span class="px-2.5 py-1 rounded text-xs {{ $report->statusBadge() }}">Status: {{ ucfirst($report->status) }}</span>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4 text-sm text-gray-600 mb-4 border-y py-3">
                    <div><strong>Pelapor:</strong> {{ $report->user->name }}</div>
                    <div><strong>Tanggal Lapor:</strong> {{ $report->created_at->format('d M Y, H:i') }}</div>
                    <div><strong>Kategori:</strong> {{ $report->category->name }}</div>
                    <div><strong>Lokasi:</strong> {{ $report->location->name }} ({{ $report->location->floor }})</div>
                    <div><strong>Petugas Ditugaskan:</strong> {{ $report->assigned_to ?? 'Belum ditugaskan' }}</div>
                    @if($report->completed_at)
                        <div><strong>Selesai Pada:</strong> {{ $report->completed_at->format('d M Y, H:i') }}</div>
                    @endif
                </div>

                <div class="mb-4">
                    <h3 class="text-sm font-semibold text-gray-700 mb-1">Deskripsi Kerusakan</h3>
                    <p class="text-sm text-gray-700 whitespace-pre-line">{{ $report->description }}</p>
                </div>

                @if($report->handling_notes)
                    <div class="mb-4 p-3 bg-blue-50 rounded border border-blue-200">
                        <h3 class="text-xs font-semibold text-blue-800 mb-1">Catatan Penanganan GA</h3>
                        <p class="text-sm text-blue-900">{{ $report->handling_notes }}</p>
                    </div>
                @endif

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                    @if($report->photo_before)
                        <div>
                            <p class="text-xs font-semibold text-gray-600 mb-1">Foto Sebelum Perbaikan</p>
                            <img src="{{ asset('storage/' . $report->photo_before) }}" alt="Foto Sebelum" class="rounded border max-h-64 object-cover w-full">
                        </div>
                    @endif
                    @if($report->photo_after)
                        <div>
                            <p class="text-xs font-semibold text-gray-600 mb-1">Foto Setelah Perbaikan</p>
                            <img src="{{ asset('storage/' . $report->photo_after) }}" alt="Foto Sesudah" class="rounded border max-h-64 object-cover w-full">
                        </div>
                    @endif
                </div>
            </div>

            @if($report->status === 'selesai')
                <div class="bg-white p-6 rounded-lg shadow-sm border">
                    <h2 class="text-lg font-semibold text-gray-800 mb-3">Evaluasi & Rating Penanganan</h2>
                    @if($report->rating)
                        <div class="text-sm">
                            <p class="text-yellow-500 text-lg mb-1">
                                {{ str_repeat('★', $report->rating) }}{{ str_repeat('☆', 5 - $report->rating) }} ({{ $report->rating }}/5)
                            </p>
                            <p class="text-gray-700">{{ $report->feedback ?: 'Tidak ada komentar tambahan.' }}</p>
                        </div>
                    @elseif(auth()->id() === $report->user_id)
                        <form action="{{ route('reports.rate', $report) }}" method="POST" class="space-y-3">
                            @csrf
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Beri Rating (1 - 5)</label>
                                <select name="rating" required class="border-gray-300 rounded-md text-sm">
                                    <option value="5">5 - Sangat Puas</option>
                                    <option value="4">4 - Puas</option>
                                    <option value="3">3 - Cukup</option>
                                    <option value="2">2 - Kurang</option>
                                    <option value="1">1 - Sangat Kurang</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Ulasan / Masukan</label>
                                <textarea name="feedback" rows="2" class="w-full border-gray-300 rounded-md text-sm" placeholder="Bagaimana hasil perbaikannya?"></textarea>
                            </div>
                            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-md text-sm hover:bg-green-700">Kirim Rating</button>
                        </form>
                    @else
                        <p class="text-sm text-gray-500">Pelapor belum memberikan rating.</p>
                    @endif
                </div>
            @endif
        </div>

        <div class="space-y-6">
            @if(auth()->user()->isGa())
                <div class="bg-white p-5 rounded-lg shadow-sm border">
                    <h2 class="text-base font-bold text-gray-800 mb-4">Panel Penanganan (GA)</h2>
                    <form action="{{ route('reports.handle', $report) }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                        @csrf
                        @method('PATCH')
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Status</label>
                            <select name="status" class="w-full border-gray-300 rounded-md text-sm">
                                @foreach(['menunggu', 'diverifikasi', 'diproses', 'selesai', 'ditolak'] as $st)
                                    <option value="{{ $st }}" @selected($report->status === $st)>{{ ucfirst($st) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Prioritas</label>
                            <select name="priority" class="w-full border-gray-300 rounded-md text-sm">
                                @foreach(['rendah', 'sedang', 'tinggi', 'darurat', 'selesai'] as $pr)
                                    <option value="{{ $pr }}" @selected($report->priority === $pr)>{{ ucfirst($pr) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Tugaskan Petugas</label>
                            <input type="text" name="assigned_to" value="{{ old('assigned_to', $report->assigned_to) }}" class="w-full border-gray-300 rounded-md text-sm" placeholder="Contoh: Andi (Teknisi)">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Catatan Penanganan</label>
                            <textarea name="handling_notes" rows="3" class="w-full border-gray-300 rounded-md text-sm">{{ $report->handling_notes }}</textarea>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Foto Setelah Perbaikan (Opsional)</label>
                            <input type="file" name="photo_after" accept="image/jpeg,image/png" class="w-full text-xs text-gray-500">
                        </div>
                        <button type="submit" class="w-full bg-indigo-600 text-white py-2 rounded-md text-sm font-medium hover:bg-indigo-700">
                            Simpan Perubahan
                        </button>
                    </form>
                </div>
            @endif

            <div class="bg-white p-5 rounded-lg shadow-sm border">
                <h2 class="text-base font-bold text-gray-800 mb-4">Riwayat Status</h2>
                <ol class="relative border-l border-gray-200 ml-2 space-y-4">
                    @foreach($report->histories as $history)
                        <li class="ml-4">
                            <div class="absolute w-2.5 h-2.5 bg-indigo-600 rounded-full -left-1.5 border border-white mt-1.5"></div>
                            <time class="text-[11px] text-gray-400">{{ $history->created_at->format('d/m/Y H:i') }}</time>
                            <h3 class="text-sm font-semibold text-gray-800">{{ ucfirst($history->new_status) }}</h3>
                            <p class="text-xs text-gray-600">{{ $history->notes }}</p>
                            <p class="text-[11px] text-gray-400">Oleh: {{ $history->user->name }}</p>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>
    </div>
</x-app-layout>
