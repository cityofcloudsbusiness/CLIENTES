<?php

namespace Database\Factories;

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
        $name = fake()->name();
        $parts = preg_split('/\s+/', trim($name)) ?: ['CO'];
        $initials = strtoupper(substr($parts[0], 0, 1).(isset($parts[1]) ? substr($parts[1], 0, 1) : substr($parts[0], 1, 1)));

        return [
            'ctr_code' => 'CTR-'.fake()->unique()->numberBetween(20000, 99999),
            'name' => $name,
            'email' => fake()->unique()->safeEmail(),
            'cpf_last4' => (string) fake()->numberBetween(1000, 9999),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('1234'),
            'pin_hash' => Hash::make('1234'),
            'shift' => fake()->randomElement(['manha', 'tarde', 'noite']),
            'xp_total' => fake()->numberBetween(100, 1200),
            'level' => 2,
            'rank_title' => 'Observador de Risco',
            'streak_days' => fake()->numberBetween(1, 10),
            'longest_streak' => fake()->numberBetween(3, 15),
            'last_activity_date' => now()->toDateString(),
            'is_admin' => false,
            'is_active' => true,
            'avatar_initials' => $initials,
            'remember_token' => Str::random(10),
        ];
    }

    public function unverified(): static
    {
        return $this->state(fn (array $attributes): array => [
            'email_verified_at' => null,
        ]);
    }
}
