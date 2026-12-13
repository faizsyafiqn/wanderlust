<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tiket_tempat_wisata', function (Blueprint $table) {
            if (!Schema::hasColumn('tiket_tempat_wisata', 'harga_weekend')) {
                $table->unsignedBigInteger('harga_weekend')->nullable()->after('harga');
            }
            if (!Schema::hasColumn('tiket_tempat_wisata', 'status_aktif')) {
                $table->boolean('status_aktif')->default(true)->after('is_active');
            }
        });
    }

    public function down(): void
    {
        Schema::table('tiket_tempat_wisata', function (Blueprint $table) {
            $cols = [];
            if (Schema::hasColumn('tiket_tempat_wisata', 'harga_weekend')) $cols[] = 'harga_weekend';
            if (Schema::hasColumn('tiket_tempat_wisata', 'status_aktif'))  $cols[] = 'status_aktif';
            if (!empty($cols)) $table->dropColumn($cols);
        });
    }
};
