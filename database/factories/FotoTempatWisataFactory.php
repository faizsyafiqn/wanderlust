<?php

namespace Database\Factories;

use App\Models\TempatWisata;
use Illuminate\Database\Eloquent\Factories\Factory;

class FotoTempatWisataFactory extends Factory
{
    public function definition(): array
    {
        $lock = random_int(1, 9999);

        return [
            'tempat_wisata_id' => TempatWisata::factory(),
            'foto_wisata' => "https://loremflickr.com/640/480/travel?lock={$lock}",
            'urutan' => 1,
        ];
    }
}