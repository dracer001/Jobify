<?php

namespace Database\Factories;

use App\Enums\JobStatus;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class JobFactory extends Factory
{
    public function definition(): array
    {
        return [
            'client_id' => User::factory(),
            'category_id' => Category::inRandomOrder()->value('id'),
            'title' => fake()->randomElement([
                'Build a landing page for my bakery',
                'Design a logo for a fintech startup',
                'Translate product docs into French',
                'Fix bugs in my Laravel API',
                'Edit a 5-minute promo video',
                'Write 10 SEO blog posts',
                'Mobile app for a delivery business',
                'Set up an online store',
            ]),
            'description' => fake()->paragraph(4),
            'budget_minor' => fake()->numberBetween(5, 200) * 100000,
            'currency' => 'NGN',
            'deadline_on' => fake()->dateTimeBetween('+1 week', '+2 months'),
            'status' => JobStatus::Open,
        ];
    }

    public function inProgress(): static
    {
        return $this->state(fn () => [
            'provider_id' => User::factory(),
            'status' => JobStatus::InProgress,
            'awarded_at' => now(),
        ]);
    }
}