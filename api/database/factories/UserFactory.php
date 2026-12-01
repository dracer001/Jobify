<?php

namespace Database\Factories;

use App\Enums\AccountType;
use App\Models\ProviderProfile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'account_type' => AccountType::Individual,
            'bio' => fake()->sentence(12),
            'country' => 'Nigeria',
            'city' => fake()->randomElement(['Lagos', 'Abuja', 'Port Harcourt', 'Ibadan', 'Enugu', 'Kano', 'Niger', 'Kaduna', 'Benin City', 'Jos']),
        ];
    }

    public function organization(): static
    {
        return $this->state(fn () => [
            'name' => fake()->company(),
            'account_type' => AccountType::Organization,
        ]);
    }

    public function provider(): static
    {
        return $this->afterCreating(function (User $user) {
            ProviderProfile::factory()->for($user)->create();
        });
    }
}