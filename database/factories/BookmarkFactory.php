<?php

namespace Database\Factories;

use App\Models\TempatWisata;
use App\Models\Wisatawan;
use Illuminate\Database\Eloquent\Factories\Factory;

class BookmarkFactory extends Factory
{
    public function definition(): array
    {
        $kategoris = ['Favorit', 'Ingin Dikunjungi', 'Wishlist'];
        $catatanList = ['Rencana liburan akhir pekan', 'Destinasi wajib dikunjungi', null];

        return [
            'wisatawan_id' => Wisatawan::factory(),
            'tempat_wisata_id' => TempatWisata::factory(),
            'tanggal_simpan' => now()->subDays(random_int(0, 30)),
            'catatan' => $catatanList[array_rand($catatanList)],
            'kategori' => $kategoris[array_rand($kategoris)],
        ];
    }
}