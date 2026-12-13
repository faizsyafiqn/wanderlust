<?php

namespace Database\Factories;

use App\Models\TempatWisata;
use App\Models\Wisatawan;
use Illuminate\Database\Eloquent\Factories\Factory;

class PenilaianFactory extends Factory
{
    public function definition(): array
    {
        $ulasanList = [
            'Pemandangannya sangat indah dan fasilitasnya cukup nyaman untuk keluarga.',
            'Tempatnya bersih, akses mudah dijangkau, dan pelayanan petugas ramah.',
            'Pengalaman yang menyenangkan, cocok untuk wisata akhir pekan.',
        ];
        $judulList = [
            'Pengalaman wisata yang berkesan',
            'Sangat direkomendasikan',
            'Nyaman dan menyenangkan',
        ];
        $statusList = ['aktif', 'nonaktif'];
        $lock = random_int(1, 9999);

        return [
            'wisatawan_id' => Wisatawan::factory(),
            'tempat_wisata_id' => TempatWisata::factory(),
            'penilaian' => random_int(1, 5),
            'ulasan' => $ulasanList[array_rand($ulasanList)],
            'judul_ulasan' => $judulList[array_rand($judulList)],
            'foto_ulasan' => "https://loremflickr.com/640/480/review?lock={$lock}",
            'tanggal_penilaian' => now()->subDays(random_int(0, 100)),
            'status_penilaian' => $statusList[array_rand($statusList)],
        ];
    }
}