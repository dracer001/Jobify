<?php

namespace Database\Seeders;

use App\Models\Job;
use App\Models\Proposal;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $skills = Skill::all();

        User::factory()->create([
            'name' => 'Demo User',
            'email' => 'demo@jobify.test',
        ]);

        $providers = User::factory()->count(15)->provider()->create();

        $providers->each(function (User $provider) use ($skills) {
            $provider->providerProfile->skills()->attach(
                $skills->random(rand(2, 5))->pluck('id')
            );
        });

        $clients = User::factory()->count(8)->create();

        foreach ($clients as $client) {
            Job::factory()->count(3)->for($client, 'client')->create()->each(
                fn (Job $job) => $job->skills()->attach($skills->random(rand(1, 4))->pluck('id'))
            );
        }

        Job::factory()->inProgress()
            ->for($clients->first(), 'client')
            ->for($providers->first(), 'provider')
            ->create();

        Job::where('status', 'open')->get()->each(function (Job $job) use ($providers) {
            $providers->random(3)->each(
                fn (User $provider) => Proposal::factory()->for($job)->for($provider, 'provider')->create()
            );
        });
    }
}