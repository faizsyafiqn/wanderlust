<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\FotoTempatWisata;
use App\Models\TempatWisata;

class FotoTempatWisataSeeder extends Seeder {
    public function run(): void {
        $wisatas = TempatWisata::all();

        foreach ($wisatas as $wisata) {
            // Mengubah nama wisata jadi huruf kecil dan spasi jadi underscore
            $namaFile = strtolower(str_replace(' ', '_', $wisata->nama_tempat)) . '.jpg';

            FotoTempatWisata::create([
                'tempat_wisata_id' => $wisata->id,
                'foto_wisata' => 'images/Images/wisata' . $namaFile, 
                'urutan' => 1,
            ]);
        }
    }
}