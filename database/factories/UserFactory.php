<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    public function definition(): array
    {
        $faker = $this->faker ?? \Faker\Factory::create(config('app.faker_locale', 'id_ID'));

        $roles = ['administrator', 'wisatawan', 'pemilik'];

        return [
            'name' => $faker ? $faker->name() : 'User ' . Str::random(6),
            'email' => $faker ? $faker->unique()->safeEmail() : 'user_' . Str::lower(Str::random(8)) . '@example.com',
            'password' => bcrypt('password'),
            'peran' => $faker ? $faker->randomElement($roles) : $roles[array_rand($roles)],
        ];
    }
}