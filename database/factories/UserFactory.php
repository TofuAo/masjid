<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<User> */
class UserFactory extends Factory
{
    protected $model = User::class;

    public function definition(): array
    {
        return [
            'nama' => fake()->name(),
            'telefon' => fake()->unique()->numerify('01#########'),
            'email' => fake()->unique()->safeEmail(),
            'password' => 'password',
            'umur' => 20,
            'role' => 'student',
            'status' => 'aktif',
        ];
    }
}