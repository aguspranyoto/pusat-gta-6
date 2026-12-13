<?php

namespace Database\Factories;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    protected static ?string $password;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'username' => 'warga_'.strtolower(Str::random(8)),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'role' => UserRole::User,
            'reputation_points' => 0,
            'is_banned' => false,
            'remember_token' => Str::random(10),
        ];
    }

    public function unverified(): static
    {
        return $this->state(fn (array $attributes): array => [
            'email_verified_at' => null,
        ]);
    }

    public function admin(): static
    {
        return $this->state(fn (array $attributes): array => [
            'role' => UserRole::Admin,
            'reputation_points' => 1500,
        ]);
    }

    public function moderator(): static
    {
        return $this->state(fn (array $attributes): array => [
            'role' => UserRole::Moderator,
            'reputation_points' => 600,
        ]);
    }

    public function banned(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_banned' => true,
        ]);
    }

    public function veteran(): static
    {
        return $this->state(fn (array $attributes): array => [
            'created_at' => now()->subDays(14),
            'updated_at' => now()->subDays(14),
        ]);
    }
}
