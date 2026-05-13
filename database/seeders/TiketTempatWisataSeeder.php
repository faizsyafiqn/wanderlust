<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TiketTempatWisata;
use App\Models\TempatWisata;

class TiketTempatWisataSeeder extends Seeder {
    public function run(): void {
        $wisatas = TempatWisata::all();

        foreach ($wisatas as $wisata) {
            TiketTempatWisata::factory()->count(2)->create([
                'tempat_wisata_id' => $wisata->id,
            ]);
        }
    }
}