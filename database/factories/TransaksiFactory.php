<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Wisatawan;
use App\Models\TiketTempatWisata;
use Illuminate\Support\Str;

class TransaksiFactory extends Factory {
    public function definition(): array {
        return [
            'wisatawan_id' => Wisatawan::factory(),
            'tiket_id' => TiketTempatWisata::factory(),
            'jumlah_tiket' => $this->faker->numberBetween(1, 5),
            'status_transaksi' => $this->faker->randomElement(['pending', 'berhasil', 'gagal']),
            'tanggal_transaksi' => now()->subDays(rand(0, 30)),
            'total_harga' => function (array $attr) {
                return $attr['jumlah_tiket'] * TiketTempatWisata::find($attr['tiket_id'])->harga;
            },
            'kode_transaksi' => strtoupper(Str::random(10)),
            'catatan_transaksi' => $this->faker->optional()->sentence(),
        ];
    }
}