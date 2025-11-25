<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\User;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state (PopSpace schema).
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'email' => fake()->unique()->safeEmail(),
            'telephone' => '+226' . fake()->numerify('## ## ## ##'),
            'pseudonyme' => fake()->unique()->userName(),
            'password' => static::$password ??= Hash::make('password'),
            'status' => 'active',
            'email_verified' => true,
            'email_verified_at' => now(),
            'profile_completed' => true,
            'invitation_code' => 'TEST-' . Str::random(8),
            'remember_token' => Str::random(10),
            'two_factor_secret' => null,
            'two_factor_recovery_codes' => null,
            'two_factor_confirmed_at' => null,
        ];
    }

    /**
     * Indicate that the user's email should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified' => false,
            'email_verified_at' => null,
        ]);
    }

    /**
     * Indicate that the user has pending status.
     */
    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'pending',
        ]);
    }

    /**
     * Indicate that the user does not have two-factor authentication enabled.
     */
    public function withoutTwoFactor(): static
    {
        return $this->state(fn (array $attributes) => [
            'two_factor_secret' => null,
            'two_factor_recovery_codes' => null,
            'two_factor_confirmed_at' => null,
        ]);
    }

    /**
     * Create an admin profile (email login).
     */
    public function admin(): static
    {
        return $this->afterCreating(function (User $user) {
            $user->roles()->create(['role' => 'admin']);
        });
    }

    /**
     * Create a POP PARRAIN profile (telephone login).
     */
    public function parrain(): static
    {
        return $this->afterCreating(function (User $user) {
            $user->roles()->create(['role' => 'parrain']);
        });
    }
}
