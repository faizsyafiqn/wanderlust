<?php

namespace Database\Factories;

use App\Models\TempatWisata;
use Illuminate\Database\Eloquent\Factories\Factory;

class TiketTempatWisataFactory extends Factory
{
    public function definition(): array
    {
        $namaTiket = ['Reguler', 'VIP', 'Anak-anak', 'Dewasa'];
        $lock = random_int(1, 9999);

        return [
            'tempat_wisata_id' => TempatWisata::factory(),
            'nama_tiket' => $namaTiket[array_rand($namaTiket)],
            'harga' => random_int(10000, 200000),
            'jumlah' => random_int(50, 500),
            'deskripsi' => 'Tiket masuk resmi destinasi wisata Wanderlust.',
            'foto_tiket' => "https://loremflickr.com/640/480/ticket?lock={$lock}",
        ];
    }
}