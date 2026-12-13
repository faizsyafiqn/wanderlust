<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasTable('tempat_wisata')) {
            return;
        }

        // Jika kolom status belum ada, buat terlebih dahulu agar MODIFY COLUMN tidak gagal (1054)
        if (! Schema::hasColumn('tempat_wisata', 'status')) {
            Schema::table('tempat_wisata', function (Blueprint $table) {
                $table->string('status', 20)->default('pending');
            });
        } else {
            // 1. Ubah ke VARCHAR agar bebas dari batasan ENUM lama
            DB::statement("ALTER TABLE tempat_wisata MODIFY COLUMN status VARCHAR(20) NOT NULL DEFAULT 'pending'");
        }

        // 2. Normalisasi nilai yang tidak termasuk dalam ('pending', 'approved', 'rejected')
        DB::statement("
            UPDATE tempat_wisata
            SET status = 'pending'
            WHERE status IS NULL OR status NOT IN ('pending', 'approved', 'rejected')
        ");

        // 3. Terapkan ENUM baru dengan default 'pending'
        DB::statement("ALTER TABLE tempat_wisata MODIFY COLUMN status ENUM('pending', 'approved', 'rejected') NOT NULL DEFAULT 'pending'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasTable('tempat_wisata') || ! Schema::hasColumn('tempat_wisata', 'status')) {
            return;
        }

        DB::statement("ALTER TABLE tempat_wisata MODIFY COLUMN status VARCHAR(20) NOT NULL DEFAULT 'Aktif'");
        DB::statement("
            UPDATE tempat_wisata
            SET status = 'Aktif'
            WHERE status IS NULL OR status NOT IN ('Aktif', 'Nonaktif')
        ");
        DB::statement("ALTER TABLE tempat_wisata MODIFY COLUMN status ENUM('Aktif', 'Nonaktif') NOT NULL DEFAULT 'Aktif'");
    }
};