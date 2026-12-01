<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ProviderProfileFactory extends Factory
{
    public function definition(): array
    {
        return [
            'headline' => fake()->randomElement([
                'Full-stack developer who ships fast',
                'Brand and logo designer',
                'Copywriter for startups',
                'Mobile app developer (Flutter)',
                'Video editor and motion designer',
            ]),
            'hourly_rate_minor' => fake()->numberBetween(20, 150) * 100000,
            'is_available' => true,
        ];
    }
}