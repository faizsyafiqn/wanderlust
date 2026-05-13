<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Penilaian;
use App\Models\Wisatawan;
use App\Models\TempatWisata;

class PenilaianSeeder extends Seeder {
    public function run(): void {
        $wisatawans = Wisatawan::all();
        $wisatas = TempatWisata::all();

        if($wisatas->count() == 0 || $wisatawans->count() == 0) return;

        foreach(range(1, 15) as $index) {
            Penilaian::factory()->create([
                'wisatawan_id' => $wisatawans->random()->id,
                'tempat_wisata_id' => $wisatas->random()->id,
            ]);
        }
    }
}