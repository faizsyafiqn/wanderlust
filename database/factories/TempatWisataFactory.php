<?php

namespace Database\Factories;

use App\Models\PemilikTempatWisata;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class TempatWisataFactory extends Factory
{
    public function definition(): array
    {
        $namaTempat = [
            'Taman Wisata Alam',
            'Puncak Pesona',
            ' Lembah Hijau',
            'Kampung Budaya',
            'Bukit Panorama',
        ];
        $kategori = ['Alam', 'Budaya', 'Buatan', 'Kuliner', 'Edukasi'];
        $kota = ['Bandung', 'Malang', 'Yogyakarta', 'Gianyar', 'Lombok Tengah'];
        $alamat = [
            'Jl. Raya Destinasi No. 10',
            'Kawasan Wisata Utama KM 5',
            'Jl. Lingkar Alam No. 24',
        ];

        return [
            'pemilik_id' => PemilikTempatWisata::factory(),
            'nama_tempat' => trim($namaTempat[array_rand($namaTempat)]) . ' ' . strtoupper(Str::random(4)),
            'kategori' => $kategori[array_rand($kategori)],
            'lokasi_kota' => $kota[array_rand($kota)],
            'alamat_lengkap' => $alamat[array_rand($alamat)],
            'deskripsi' => 'Destinasi wisata pilihan dengan suasana asri, fasilitas pendukung yang memadai, serta daya tarik khas daerah setempat.',
            'harga_tiket_mulai' => random_int(10000, 150000),
            'rating_rata_rata' => number_format(random_int(300, 500) / 100, 2, '.', ''),
            'foto_utama' => 'default.jpg',
            'status' => 'approved',
        ];
    }
}