<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    public function definition(): array
    {
        $roles = ['administrator', 'wisatawan', 'pemilik'];
        $suffix = Str::lower(Str::random(6));

        return [
            'name' => 'Pengguna ' . Str::upper($suffix),
            'email' => 'user_' . $suffix . '@example.com',
            'password' => bcrypt('password'),
            'peran' => $roles[array_rand($roles)],
        ];
    }
}