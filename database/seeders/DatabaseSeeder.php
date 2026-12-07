<?php

namespace Database\Seeders;

use App\Models\AppNotification;
use App\Models\Category;
use App\Models\Location;
use App\Models\Report;
use App\Models\ReportHistory;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin IT',
            'email' => 'admin@kantor.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $ga1 = User::create([
            'name' => 'Budi (Tim GA)',
            'email' => 'ga@kantor.test',
            'password' => Hash::make('password'),
            'role' => 'ga',
        ]);

        $karyawan = User::create([
            'name' => 'Siti (Karyawan)',
            'email' => 'karyawan@kantor.test',
            'password' => Hash::make('password'),
            'role' => 'karyawan',
        ]);

        $catListrik = Category::create(['name' => 'Listrik & Penerangan', 'description' => 'Lampu, stopkontak, panel listrik']);
        $catAc = Category::create(['name' => 'AC & Pendingin', 'description' => 'AC bocor, tidak dingin, remote']);
        Category::create(['name' => 'Furnitur', 'description' => 'Meja, kursi, lemari, pintu']);
        Category::create(['name' => 'Sanitasi & Air', 'description' => 'Keran, toilet, wastafel']);

        $loc1 = Location::create(['name' => 'Ruang Kerja Operasional', 'floor' => 'Lantai 2', 'building' => 'Gedung Utama']);
        $loc2 = Location::create(['name' => 'Ruang Meeting Anggrek', 'floor' => 'Lantai 3', 'building' => 'Gedung Utama']);
        Location::create(['name' => 'Toilet Pria', 'floor' => 'Lantai 2', 'building' => 'Gedung Utama']);

        $r1 = Report::create([
            'ticket_number' => 'TIK-202601-001',
            'user_id' => $karyawan->id,
            'category_id' => $catAc->id,
            'location_id' => $loc2->id,
            'assigned_to' => 'Andi (Teknisi)',
            'title' => 'AC Ruang Meeting Anggrek Bocor',
            'description' => 'Air menetes dari unit indoor AC mengenai meja rapat.',
            'priority' => 'tinggi',
            'status' => 'diproses',
            'handling_notes' => 'Sedang dibersihkan saluran pembuangannya oleh teknisi.',
            'created_at' => now()->subDays(5),
        ]);

        ReportHistory::create([
            'report_id' => $r1->id,
            'user_id' => $karyawan->id,
            'old_status' => null,
            'new_status' => 'menunggu',
            'notes' => 'Laporan dibuat oleh karyawan.',
            'created_at' => now()->subDays(5),
        ]);

        ReportHistory::create([
            'report_id' => $r1->id,
            'user_id' => $ga1->id,
            'old_status' => 'menunggu',
            'new_status' => 'diproses',
            'notes' => 'Diverifikasi dan ditugaskan ke Andi (Teknisi GA).',
            'created_at' => now()->subDays(4),
        ]);

        AppNotification::create([
            'user_id' => $karyawan->id,
            'report_id' => $r1->id,
            'title' => 'Status Laporan Diperbarui',
            'message' => 'Laporan TIK-202601-001 sedang diproses oleh tim GA.',
        ]);

        $r2 = Report::create([
            'ticket_number' => 'TIK-202601-002',
            'user_id' => $karyawan->id,
            'category_id' => $catListrik->id,
            'location_id' => $loc1->id,
            'title' => 'Lampu Meja Baris Tengah Mati',
            'description' => 'Dua lampu TL berkedip lalu mati total sejak pagi.',
            'priority' => 'sedang',
            'status' => 'menunggu',
        ]);

        ReportHistory::create([
            'report_id' => $r2->id,
            'user_id' => $karyawan->id,
            'old_status' => null,
            'new_status' => 'menunggu',
            'notes' => 'Laporan dibuat oleh karyawan.',
        ]);
    }
}
