<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class UserFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nama'          => fake()->name(),
            'role'          => 'MEMBER',
            'alamat'        => fake()->address(),
            'email'         => fake()->unique()->safeEmail(),
            'password_hash' => null,
            'no_hp'         => fake()->numerify('08##########'),
        ];
    }

    public function owner(): static
    {
        return $this->state(fn () => ['role' => 'OWNER', 'password_hash' => 'password']);
    }

    public function member(): static
    {
        return $this->state(fn () => ['role' => 'MEMBER', 'password_hash' => null]);
    }
}
