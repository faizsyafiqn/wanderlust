<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\PemilikTempatWisata;

class TempatWisataFactory extends Factory {
    public function definition(): array {
        return [
            'pemilik_id' => PemilikTempatWisata::factory(),
            'nama_tempat' => $this->faker->company(),
            'kategori' => $this->faker->randomElement(['Alam', 'Budaya', 'Buatan', 'Kuliner', 'Edukasi']),
            'lokasi_kota' => $this->faker->city(),
            'alamat_lengkap' => $this->faker->address(),
            'deskripsi' => $this->faker->paragraph(4),
            'harga_tiket_mulai' => $this->faker->numberBetween(10000, 150000),
            'rating_rata_rata' => $this->faker->randomFloat(2, 3, 5),
            'foto_utama' => "default.jpg",
        ];
    }
}