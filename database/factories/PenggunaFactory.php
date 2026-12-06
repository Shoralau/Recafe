<?php

namespace Database\Factories;

use App\Models\Pengguna;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Pengguna>
 */
class PenggunaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'id_pengguna' => fake()->unique()->regexify('[A-Z0-9]{7}'),
            'email' => fake()->unique()->safeEmail(),
            'username' => fake()->unique()->userName(),
            'password' => 'user123',
            'role' => 'user',
        ];
    }

    public function admin(): static
    {
        return $this->state(fn (array $attributes): array => [
            'email' => 'admin@example.com',
            'username' => 'admin',
            'password' => 'admin123',
            'role' => 'admin',
        ]);
    }

    public function user(): static
    {
        return $this->state(fn (array $attributes): array => [
            'email' => 'user@example.com',
            'username' => 'user',
            'password' => 'user123',
            'role' => 'user',
        ]);
    }
}
