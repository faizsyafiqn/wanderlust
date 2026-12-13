<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Change to VARCHAR to avoid enum restrictions
        DB::statement("ALTER TABLE tempat_wisata MODIFY COLUMN status VARCHAR(20)");

        // 2. Normalize data
        DB::statement("UPDATE tempat_wisata SET status = 'pending'");

        // 3. Change to new ENUM with default
        DB::statement("ALTER TABLE tempat_wisata MODIFY COLUMN status ENUM('pending', 'approved', 'rejected') NOT NULL DEFAULT 'pending'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE tempat_wisata MODIFY COLUMN status ENUM('Aktif', 'Nonaktif') NOT NULL DEFAULT 'Aktif'");
    }
};
