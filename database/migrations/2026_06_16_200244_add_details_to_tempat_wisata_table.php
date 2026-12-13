<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('tempat_wisata', function (Blueprint $table) {
            if (!Schema::hasColumn('tempat_wisata', 'waktu_buka')) {
                $table->time('waktu_buka')->nullable();
            }
            if (!Schema::hasColumn('tempat_wisata', 'waktu_tutup')) {
                $table->time('waktu_tutup')->nullable();
            }
            if (!Schema::hasColumn('tempat_wisata', 'fasilitas')) {
                $table->text('fasilitas')->nullable();
            }
            if (!Schema::hasColumn('tempat_wisata', 'jam_buka')) {
                $table->json('jam_buka')->nullable();
            }
            if (!Schema::hasColumn('tempat_wisata', 'jam_tutup')) {
                $table->json('jam_tutup')->nullable();
            }
            if (!Schema::hasColumn('tempat_wisata', 'latitude')) {
                $table->string('latitude')->nullable();
            }
            if (!Schema::hasColumn('tempat_wisata', 'longitude')) {
                $table->string('longitude')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tempat_wisata', function (Blueprint $table) {
            $columnsToDrop = [];
            foreach (['waktu_buka', 'waktu_tutup', 'fasilitas', 'jam_buka', 'jam_tutup', 'latitude', 'longitude'] as $col) {
                if (Schema::hasColumn('tempat_wisata', $col)) {
                    $columnsToDrop[] = $col;
                }
            }
            if (!empty($columnsToDrop)) {
                $table->dropColumn($columnsToDrop);
            }
        });
    }
};
