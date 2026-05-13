<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('bookmark', function (Blueprint $table) {
            $table->id();
            $table->foreignId('wisatawan_id')->constrained('wisatawan')->onDelete('cascade');
            $table->foreignId('tempat_wisata_id')->constrained('tempat_wisata')->onDelete('cascade');
            $table->date('tanggal_simpan')->nullable();
            $table->text('catatan')->nullable();
            $table->string('kategori')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('bookmark');
    }
};