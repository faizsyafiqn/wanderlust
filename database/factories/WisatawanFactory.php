<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Wisatawan;
use Illuminate\Database\Eloquent\Factories\Factory;

class WisatawanFactory extends Factory
{
    protected $model = Wisatawan::class;

    public function definition(): array
    {
        $jenisKelamin = ['L', 'P'];
        $statusAkun = ['aktif', 'nonaktif'];
        $kotaAsal = ['Bandung', 'Jakarta', 'Surabaya', 'Yogyakarta', 'Semarang'];
        $preferensi = ['Pantai', 'Gunung', 'Kuliner', 'Edukasi', 'Sejarah'];
        $alamats = ['Jl. Melati No. 8', 'Jl. Kenanga No. 15', 'Jl. Sudirman No. 27'];

        return [
            'id_user' => User::factory()->state(['peran' => 'wisatawan']),
            'tanggal_lahir' => now()->subYears(random_int(18, 45))->format('Y-m-d'),
            'jenis_kelamin' => $jenisKelamin[array_rand($jenisKelamin)],
            'alamat' => $alamats[array_rand($alamats)],
            'usia' => random_int(15, 65),
            'status_akun' => $statusAkun[array_rand($statusAkun)],
            'kota_asal' => $kotaAsal[array_rand($kotaAsal)],
            'preferensi_wisata' => $preferensi[array_rand($preferensi)],
        ];
    }
}