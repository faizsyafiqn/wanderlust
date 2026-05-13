<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash; // Tambahkan ini untuk enkripsi password

class UserSeeder extends Seeder {
    public function run(): void {

        // Kode lama tetap biarkan di bawahnya jika ingin data dummy tambahan
        User::factory()->count(10)->create(['peran' => 'administrator']);
        User::factory()->count(9)->create(['peran' => 'wisatawan']); // Kurangi 1 karena sudah dibuat di atas
        User::factory()->count(10)->create(['peran' => 'pemilik']);
    }
}