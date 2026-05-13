<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Transaksi;
use App\Models\Wisatawan;
use App\Models\TiketTempatWisata;

class TransaksiSeeder extends Seeder {
    public function run(): void {
        $tikets = TiketTempatWisata::all();
        $wisatawans = Wisatawan::all();

        if($tikets->count() == 0 || $wisatawans->count() == 0) return;

        foreach(range(1, 20) as $index) {
            Transaksi::factory()->create([
                'wisatawan_id' => $wisatawans->random()->id,
                'tiket_id' => $tikets->random()->id, 
            ]);
        }
    }
}