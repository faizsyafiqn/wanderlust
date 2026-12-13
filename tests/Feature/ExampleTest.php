<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::dropIfExists('tempat_wisata');
        Schema::create('tempat_wisata', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pemilik_id')->nullable();
            $table->string('nama_tempat');
            $table->string('kategori')->default('Alam');
            $table->string('lokasi_kota')->default('Bandung');
            $table->text('alamat_lengkap')->nullable();
            $table->text('deskripsi')->nullable();
            $table->decimal('harga_tiket_mulai', 10, 2)->default(50000);
            $table->string('status')->default('approved');
            $table->string('foto_utama')->nullable();
            $table->decimal('rating_rata_rata', 3, 2)->default(0);
            $table->timestamps();
        });
    }

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }
}
