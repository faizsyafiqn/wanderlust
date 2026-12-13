<?php

namespace Database\Factories;

use App\Models\Transaksi;
use Illuminate\Database\Eloquent\Factories\Factory;

class PembayaranFactory extends Factory
{
    public function definition(): array
    {
        $metode = ['QRIS', 'Transfer Bank', 'Kartu Kredit'];
        $status = ['berhasil', 'menunggu', 'gagal'];
        $lock = random_int(1, 9999);

        return [
            'transaksi_id' => Transaksi::factory(),
            'tanggal_bayar' => now(),
            'jumlah_pembayaran' => random_int(10000, 300000),
            'metode_pembayaran' => $metode[array_rand($metode)],
            'status_pembayaran' => $status[array_rand($status)],
            'bukti_pembayaran' => "https://loremflickr.com/640/480/receipt?lock={$lock}",
        ];
    }
}