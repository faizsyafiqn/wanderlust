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
            $table->text('alasan_penolakan')->nullable()->after('status');
            $table->foreignId('verified_by')->nullable()->constrained('users', 'id_user')->nullOnDelete()->after('alasan_penolakan');
            $table->timestamp('verified_at')->nullable()->after('verified_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tempat_wisata', function (Blueprint $table) {
            $table->dropForeign(['verified_by']);
            $table->dropColumn(['alasan_penolakan', 'verified_by', 'verified_at']);
        });
    }
};
