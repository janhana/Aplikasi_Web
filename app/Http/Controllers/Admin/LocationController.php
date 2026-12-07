<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Location;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    public function index()
    {
        $locations = Location::withCount('reports')->orderBy('name')->get();
        return view('admin.locations.index', compact('locations'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'floor' => 'nullable|string|max:50',
            'building' => 'nullable|string|max:100',
        ]);

        Location::create($validated);
        return back()->with('success', 'Lokasi berhasil ditambahkan.');
    }

    public function update(Request $request, Location $location)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'floor' => 'nullable|string|max:50',
            'building' => 'nullable|string|max:100',
        ]);

        $location->update($validated);
        return back()->with('success', 'Lokasi berhasil diperbarui.');
    }

    public function destroy(Location $location)
    {
        if ($location->reports()->exists()) {
            return back()->with('error', 'Lokasi tidak bisa dihapus karena masih digunakan pada laporan.');
        }

        $location->delete();
        return back()->with('success', 'Lokasi berhasil dihapus.');
    }
}
