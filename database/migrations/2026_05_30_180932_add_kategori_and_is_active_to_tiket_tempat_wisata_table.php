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
        Schema::table('tiket_tempat_wisata', function (Blueprint $table) {
            $table->string('kategori')->nullable()->after('nama_tiket');
            $table->boolean('is_active')->default(true)->after('deskripsi');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tiket_tempat_wisata', function (Blueprint $table) {
            $table->dropColumn(['kategori', 'is_active']);
        });
    }
};
