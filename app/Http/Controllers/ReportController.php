<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use App\Models\Category;
use App\Models\Location;
use App\Models\Report;
use App\Models\ReportHistory;
use App\Models\User;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $query = Report::with(['category', 'location', 'user'])->latest();

        if ($user->isKaryawan()) {
            $query->where('user_id', $user->id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('ticket_number', 'like', "%{$search}%");
            });
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }
        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }

        $reports = $query->paginate(10)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('reports.index', compact('reports', 'categories'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        $locations = Location::orderBy('name')->get();

        return view('reports.create', compact('categories', 'locations'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'location_id' => 'required|exists:locations,id',
            'description' => 'required|string',
            'photo_before' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $photoPath = null;
        if ($request->hasFile('photo_before')) {
            $photoPath = $request->file('photo_before')->store('reports/before', 'public');
        }

        $ticketNumber = 'TIK-' . now()->format('Ym') . '-' . str_pad(Report::count() + 1, 3, '0', STR_PAD_LEFT);

        $report = Report::create([
            'ticket_number' => $ticketNumber,
            'user_id' => $request->user()->id,
            'category_id' => $validated['category_id'],
            'location_id' => $validated['location_id'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'photo_before' => $photoPath,
            'status' => 'menunggu',
            'priority' => 'sedang',
        ]);

        ReportHistory::create([
            'report_id' => $report->id,
            'user_id' => $request->user()->id,
            'old_status' => null,
            'new_status' => 'menunggu',
            'notes' => 'Laporan dibuat oleh karyawan.',
        ]);

        $gaUsers = User::where('role', 'ga')->get();
        foreach ($gaUsers as $ga) {
            AppNotification::create([
                'user_id' => $ga->id,
                'report_id' => $report->id,
                'title' => 'Laporan Kerusakan Baru',
                'message' => "{$report->ticket_number}: {$report->title}",
            ]);
        }

        return redirect()->route('reports.show', $report)->with('success', 'Laporan berhasil dikirim dengan nomor tiket ' . $ticketNumber);
    }

    public function show(Request $request, Report $report)
    {
        if ($request->user()->isKaryawan() && $report->user_id !== $request->user()->id) {
            abort(403);
        }

        $report->load(['category', 'location', 'user', 'histories.user']);

        return view('reports.show', compact('report'));
    }

    public function edit(Request $request, Report $report)
    {
        $user = $request->user();
        if (!$user->isKaryawan() || $report->user_id !== $user->id) {
            abort(403);
        }

        if ($report->status !== 'menunggu') {
            return redirect()->route('reports.show', $report)->with('error', 'Laporan tidak dapat diedit karena sudah ditanggapi oleh tim GA.');
        }

        $categories = Category::orderBy('name')->get();
        $locations = Location::orderBy('name')->get();

        return view('reports.edit', compact('report', 'categories', 'locations'));
    }

    public function update(Request $request, Report $report)
    {
        $user = $request->user();
        if (!$user->isKaryawan() || $report->user_id !== $user->id) {
            abort(403);
        }

        if ($report->status !== 'menunggu') {
            return redirect()->route('reports.show', $report)->with('error', 'Laporan tidak dapat diedit karena sudah ditanggapi oleh tim GA.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'location_id' => 'required|exists:locations,id',
            'description' => 'required|string',
            'photo_before' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('photo_before')) {
            $validated['photo_before'] = $request->file('photo_before')->store('reports/before', 'public');
        }

        $report->update($validated);

        return redirect()->route('reports.show', $report)->with('success', 'Laporan berhasil diperbarui.');
    }

    public function destroy(Request $request, Report $report)
    {
        $user = $request->user();
        if (!$user->isAdmin() && !($user->isKaryawan() && $report->user_id === $user->id)) {
            abort(403);
        }

        if ($user->isKaryawan() && $report->status !== 'menunggu') {
            return redirect()->route('reports.show', $report)->with('error', 'Laporan tidak dapat dihapus karena sudah ditanggapi oleh tim GA.');
        }

        $report->delete();

        return redirect()->route('reports.index')->with('success', 'Laporan berhasil dihapus.');
    }

    public function handle(Request $request, Report $report)
    {
        $validated = $request->validate([
            'status' => 'required|in:menunggu,diverifikasi,diproses,selesai,ditolak',
            'priority' => 'required|in:rendah,sedang,tinggi,darurat,selesai',
            'assigned_to' => 'nullable|string|max:100',
            'handling_notes' => 'nullable|string',
            'photo_after' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $oldStatus = $report->status;

        if ($request->hasFile('photo_after')) {
            $validated['photo_after'] = $request->file('photo_after')->store('reports/after', 'public');
        }

        if ($validated['status'] === 'selesai' && !$report->completed_at) {
            $validated['completed_at'] = now();
        }

        $report->update($validated);

        if ($oldStatus !== $validated['status'] || !empty($validated['handling_notes'])) {
            ReportHistory::create([
                'report_id' => $report->id,
                'user_id' => $request->user()->id,
                'old_status' => $oldStatus,
                'new_status' => $validated['status'],
                'notes' => $validated['handling_notes'] ?? 'Status/penugasan diperbarui oleh GA.',
            ]);
        }

        if ($oldStatus !== $validated['status']) {
            AppNotification::create([
                'user_id' => $report->user_id,
                'report_id' => $report->id,
                'title' => 'Status Laporan Diperbarui',
                'message' => "Laporan {$report->ticket_number} kini berstatus: " . strtoupper($validated['status']),
            ]);
        }

        return back()->with('success', 'Penanganan laporan berhasil diperbarui.');
    }

    public function rate(Request $request, Report $report)
    {
        if ($report->user_id !== $request->user()->id || $report->status !== 'selesai') {
            abort(403);
        }

        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'feedback' => 'nullable|string|max:500',
        ]);

        $report->update($validated);

        return back()->with('success', 'Terima kasih atas penilaian dan masukan Anda!');
    }
}
