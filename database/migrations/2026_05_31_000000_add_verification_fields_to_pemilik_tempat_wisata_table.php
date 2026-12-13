<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('pemilik_tempat_wisata', function (Blueprint $table) {
            $table->text('alasan_penolakan')->nullable()->after('catatan_revisi');
            $table->unsignedBigInteger('verified_by')->nullable()->after('alasan_penolakan');
            $table->timestamp('verified_at')->nullable()->after('verified_by');

            $table->foreign('verified_by')->references('id_user')->on('users')->onDelete('set null');
        });
    }

    public function down(): void {
        Schema::table('pemilik_tempat_wisata', function (Blueprint $table) {
            $table->dropForeign(['verified_by']);
            $table->dropColumn(['alasan_penolakan', 'verified_by', 'verified_at']);
        });
    }
};
