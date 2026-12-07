<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        DB::statement("ALTER TABLE reports MODIFY COLUMN priority ENUM('rendah', 'sedang', 'tinggi', 'darurat', 'selesai') NOT NULL DEFAULT 'sedang'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE reports MODIFY COLUMN priority ENUM('rendah', 'sedang', 'tinggi', 'darurat') NOT NULL DEFAULT 'sedang'");
    }
};
