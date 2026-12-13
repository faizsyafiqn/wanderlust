<?php

namespace Database\Factories;

use App\Models\TiketTempatWisata;
use App\Models\Wisatawan;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class TransaksiFactory extends Factory
{
    public function definition(): array
    {
        $statusTransaksi = ['pending', 'berhasil', 'gagal'];
        $catatan = ['Pemesanan tiket wisata', 'Booking akhir pekan', null];

        return [
            'wisatawan_id' => Wisatawan::factory(),
            'tiket_id' => TiketTempatWisata::factory(),
            'jumlah_tiket' => random_int(1, 5),
            'status_transaksi' => $statusTransaksi[array_rand($statusTransaksi)],
            'tanggal_transaksi' => now()->subDays(random_int(0, 30)),
            'total_harga' => function (array $attr) {
                $tiket = isset($attr['tiket_id']) && is_numeric($attr['tiket_id'])
                    ? TiketTempatWisata::find($attr['tiket_id'])
                    : null;
                $hargaSatuan = $tiket ? (int) $tiket->harga : 50000;

                return (int) ($attr['jumlah_tiket'] ?? 1) * $hargaSatuan;
            },
            'kode_transaksi' => strtoupper(Str::random(10)),
            'catatan_transaksi' => $catatan[array_rand($catatan)],
        ];
    }
}