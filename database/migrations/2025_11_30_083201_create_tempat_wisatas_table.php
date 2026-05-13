<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
{
    Schema::create('tempat_wisata', function (Blueprint $table) {
        $table->id();
        // foreignId('pemilik_id') akan otomatis mencari kolom 'id' di tabel 'pemilik_tempat_wisata'
        $table->foreignId('pemilik_id')->constrained('pemilik_tempat_wisata')->onDelete('cascade');
        $table->string('nama_tempat');
        $table->enum('kategori', ['Alam', 'Budaya', 'Buatan', 'Kuliner', 'Edukasi'])->default('Alam');
        $table->string('lokasi_kota');
        $table->text('alamat_lengkap');
        $table->text('deskripsi');
        $table->decimal('harga_tiket_mulai', 10, 2)->default(0);
        $table->decimal('rating_rata_rata', 3, 2)->default(0);
        $table->string('foto_utama')->nullable();
        $table->timestamps();
    });
}
    public function down(): void {
        Schema::dropIfExists('tempat_wisata');
    }
};
