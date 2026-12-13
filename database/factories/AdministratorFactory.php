<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class AdministratorFactory extends Factory
{
    public function definition(): array
    {
        $jabatans = ['Admin Sistem', 'Admin Konten', 'Supervisor'];

        return [
            'id_user' => User::factory()->state(['peran' => 'administrator']),
            'jabatan' => $jabatans[array_rand($jabatans)],
        ];
    }
}