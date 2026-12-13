<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class PemilikTempatWisataFactory extends Factory
{
    public function definition(): array
    {
        $jabatans = ['Direktur Operasional', 'Manajer Destinasi', 'Pengelola Wisata'];
        $organisasi = ['PT Nusantara Wisata', 'CV Pesona Alam', 'PT Cakrawala Trip'];
        $alamats = ['Jl. Raya Wisata No. 12, Bandung', 'Jl. Merdeka No. 45, Malang', 'Jl. Diponegoro No. 88, Yogyakarta'];
        $statusAkun = ['aktif', 'nonaktif'];
        $catatan = ['Akun terverifikasi', 'Menunggu kelengkapan berkas', null];
        $lock = random_int(1, 9999);

        return [
            'id_user' => User::factory()->state(['peran' => 'pemilik']),
            'jabatan' => $jabatans[array_rand($jabatans)],
            'nama_organisasi' => $organisasi[array_rand($organisasi)] . ' ' . strtoupper(Str::random(3)),
            'alamat_bisnis' => $alamats[array_rand($alamats)],
            'npwp' => sprintf('%02d.%03d.%03d.%d-%03d.%03d', random_int(10, 99), random_int(100, 999), random_int(100, 999), random_int(0, 9), random_int(100, 999), random_int(100, 999)),
            'siu' => sprintf('SIU-%04d-%04d', random_int(1000, 9999), random_int(1000, 9999)),
            'foto_organisasi' => "https://loremflickr.com/640/480/building?lock={$lock}",
            'status_akun' => $statusAkun[array_rand($statusAkun)],
            'catatan_revisi' => $catatan[array_rand($catatan)],
        ];
    }
}