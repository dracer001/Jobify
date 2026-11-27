<?php

namespace Database\Factories;

use App\Enums\ProposalStatus;
use App\Models\Job;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProposalFactory extends Factory
{
    public function definition(): array
    {
        return [
            'job_id' => Job::factory(),
            'provider_id' => User::factory(),
            'price_minor' => fake()->numberBetween(5, 200) * 100000,
            'delivery_days' => fake()->numberBetween(2, 30),
            'message' => fake()->paragraph(2),
            'status' => ProposalStatus::Pending,
        ];
    }
}