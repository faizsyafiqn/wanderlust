<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transaksi', function (Blueprint $table) {
            if (!Schema::hasColumn('transaksi', 'is_used')) {
                $table->boolean('is_used')->default(false)->after('catatan_transaksi');
            }
            if (!Schema::hasColumn('transaksi', 'scanned_at')) {
                $table->timestamp('scanned_at')->nullable()->after('is_used');
            }
            if (!Schema::hasColumn('transaksi', 'scanned_by')) {
                $table->unsignedBigInteger('scanned_by')->nullable()->after('scanned_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('transaksi', function (Blueprint $table) {
            $columns = [];
            foreach (['scanned_by', 'scanned_at', 'is_used'] as $column) {
                if (Schema::hasColumn('transaksi', $column)) {
                    $columns[] = $column;
                }
            }
            if (!empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};
