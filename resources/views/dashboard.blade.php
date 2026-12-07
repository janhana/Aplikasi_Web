<x-app-layout>
    <div class="dashboard-heading flex justify-between items-center mb-6">
        <div>
            <p class="dashboard-eyebrow">Ringkasan aktivitas</p>
            <h1 class="text-2xl font-bold text-gray-800">Dashboard Pelaporan Fasilitas</h1>
        </div>
        @if(auth()->user()->isKaryawan())
            <a href="{{ route('reports.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-indigo-700">
                + Buat Laporan Baru
            </a>
        @endif
    </div>

    <div class="dashboard-stats grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="dashboard-stat dashboard-stat-total bg-white p-5 rounded-lg shadow-sm border">
            <p class="text-sm text-gray-500">Total Laporan</p>
            <p class="text-3xl font-bold text-gray-800 mt-1">{{ $totalReports }}</p>
        </div>
        <div class="dashboard-stat dashboard-stat-pending bg-white p-5 rounded-lg shadow-sm border">
            <p class="text-sm text-gray-500">Sedang Berjalan / Menunggu</p>
            <p class="text-3xl font-bold text-yellow-600 mt-1">{{ $pendingReports }}</p>
        </div>
        <div class="dashboard-stat dashboard-stat-complete bg-white p-5 rounded-lg shadow-sm border">
            <p class="text-sm text-gray-500">Selesai Ditangani</p>
            <p class="text-3xl font-bold text-green-600 mt-1">{{ $completedReports }}</p>
        </div>
    </div>

    <div class="dashboard-charts grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
        <div class="dashboard-chart bg-white p-5 rounded-lg shadow-sm border">
            <h2 class="text-sm font-semibold text-gray-700 mb-3">Laporan per Status</h2>
            <canvas id="statusChart" height="200"></canvas>
        </div>
        <div class="dashboard-chart bg-white p-5 rounded-lg shadow-sm border">
            <h2 class="text-sm font-semibold text-gray-700 mb-3">Laporan per Prioritas</h2>
            <canvas id="priorityChart" height="200"></canvas>
        </div>
        <div class="dashboard-chart bg-white p-5 rounded-lg shadow-sm border">
            <h2 class="text-sm font-semibold text-gray-700 mb-3">Laporan per Kategori</h2>
            <canvas id="categoryChart" height="200"></canvas>
        </div>
    </div>

    @if(auth()->user()->isGa())
        <div class="bg-white rounded-lg shadow-sm border overflow-hidden">
            <div class="px-5 py-4 border-b bg-red-50 flex justify-between items-center">
                <h2 class="text-sm font-semibold text-red-800">⚠️ Laporan Tertunda Lama (&gt; 3 Hari Belum Selesai)</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-gray-600">
                        <tr>
                            <th class="px-4 py-3 text-left">Tiket</th>
                            <th class="px-4 py-3 text-left">Judul</th>
                            <th class="px-4 py-3 text-left">Lokasi</th>
                            <th class="px-4 py-3 text-left">Prioritas</th>
                            <th class="px-4 py-3 text-left">Status</th>
                            <th class="px-4 py-3 text-left">Dibuat</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($delayedReports as $report)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 font-mono text-xs">
                                    <a href="{{ route('reports.show', $report) }}" class="text-indigo-600 hover:underline">{{ $report->ticket_number }}</a>
                                </td>
                                <td class="px-4 py-3 font-medium">{{ $report->title }}</td>
                                <td class="px-4 py-3 text-gray-600">{{ $report->location->name }}</td>
                                <td class="px-4 py-3"><span class="px-2 py-0.5 rounded text-xs {{ $report->priorityBadge() }}">{{ ucfirst($report->priority) }}</span></td>
                                <td class="px-4 py-3"><span class="px-2 py-0.5 rounded text-xs {{ $report->statusBadge() }}">{{ ucfirst($report->status) }}</span></td>
                                <td class="px-4 py-3 text-gray-500">{{ $report->created_at->diffForHumans() }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-6 text-center text-gray-500">Tidak ada laporan yang tertunda lama.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    @if(auth()->user()->isKaryawan())
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-6">
            <div class="bg-white rounded-lg shadow-sm border overflow-hidden">
                <div class="px-5 py-4 border-b bg-indigo-50">
                    <h2 class="text-sm font-semibold text-indigo-800">Panduan Kategori Fasilitas</h2>
                </div>
                <div class="p-4 divide-y divide-gray-100 text-sm">
                    @forelse($categories as $cat)
                        <div class="py-2.5">
                            <p class="font-medium text-gray-800">{{ $cat->name }}</p>
                            @if($cat->description)
                                <p class="text-xs text-gray-500 mt-0.5">{{ $cat->description }}</p>
                            @endif
                        </div>
                    @empty
                        <p class="text-gray-500 text-center py-4">Belum ada data kategori.</p>
                    @endforelse
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-sm border overflow-hidden">
                <div class="px-5 py-4 border-b bg-indigo-50">
                    <h2 class="text-sm font-semibold text-indigo-800">Daftar Lokasi / Ruangan</h2>
                </div>
                <div class="p-4 divide-y divide-gray-100 text-sm">
                    @forelse($locations as $loc)
                        <div class="py-2.5 flex justify-between items-center">
                            <span class="font-medium text-gray-800">{{ $loc->name }}</span>
                            <span class="text-xs text-gray-500">{{ $loc->floor }}{{ $loc->building ? ' - ' . $loc->building : '' }}</span>
                        </div>
                    @empty
                        <p class="text-gray-500 text-center py-4">Belum ada data lokasi.</p>
                    @endforelse
                </div>
            </div>
        </div>
    @endif

    <script>
        new Chart(document.getElementById('statusChart'), {
            type: 'doughnut',
            data: {
                labels: ['Menunggu', 'Diverifikasi', 'Diproses', 'Selesai', 'Ditolak'],
                datasets: [{
                    data: [
                        {{ $statusCounts['menunggu'] ?? 0 }},
                        {{ $statusCounts['diverifikasi'] ?? 0 }},
                        {{ $statusCounts['diproses'] ?? 0 }},
                        {{ $statusCounts['selesai'] ?? 0 }},
                        {{ $statusCounts['ditolak'] ?? 0 }}
                    ],
                    backgroundColor: ['#9ca3af', '#3b82f6', '#eab308', '#22c55e', '#ef4444']
                }]
            }
        });

        new Chart(document.getElementById('priorityChart'), {
            type: 'bar',
            data: {
                labels: ['Rendah', 'Sedang', 'Tinggi', 'Darurat', 'Selesai'],
                datasets: [{
                    label: 'Jumlah',
                    data: [
                        {{ $priorityCounts['rendah'] ?? 0 }},
                        {{ $priorityCounts['sedang'] ?? 0 }},
                        {{ $priorityCounts['tinggi'] ?? 0 }},
                        {{ $priorityCounts['darurat'] ?? 0 }},
                        {{ $priorityCounts['selesai'] ?? 0 }}
                    ],
                    backgroundColor: ['#94a3b8', '#38bdf8', '#fb923c', '#dc2626', '#22c55e']
                }]
            },
            options: { plugins: { legend: { display: false } } }
        });

        new Chart(document.getElementById('categoryChart'), {
            type: 'bar',
            data: {
                labels: {!! json_encode($categoryStats->pluck('name')) !!},
                datasets: [{
                    label: 'Jumlah',
                    data: {!! json_encode($categoryStats->pluck('reports_count')) !!},
                    backgroundColor: '#6366f1'
                }]
            },
            options: { indexAxis: 'y', plugins: { legend: { display: false } } }
        });
    </script>
</x-app-layout>
