<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pembayaran;
use App\Models\Transaksi;

class PembayaranSeeder extends Seeder {
    public function run(): void {
        $transaksis = Transaksi::all();

        if($transaksis->isEmpty()) return;

        foreach ($transaksis as $transaksi) {
            Pembayaran::factory()->create([
                'transaksi_id' => $transaksi->id,
            ]);
        }
    }
}