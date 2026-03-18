<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->userName() . '@gmail.com',
            'email_verified_at' => now(),
            'phone' => '08' . fake()->numerify('##########'),
            'admin_id' => null,
            'role' => 'user',
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
        ];
    }

    public function admin(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'admin',
            'admin_id' => 'ADM' . fake()->numerify('###'),
            'email' => fake()->unique()->userName() . '@gmail.com',
            'phone' => '08' . fake()->numerify('##########'),
        ]);
    }
}