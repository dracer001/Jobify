<?php

namespace Tests\Feature;

use App\Enums\JobStatus;
use App\Enums\UserStatus;
use App\Models\Category;
use App\Models\Job;
use App\Models\Proposal;
use App\Models\User;
use Database\Seeders\CategorySeeder;
use Illuminate\Database\QueryException;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DataModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_job_posted_through_relationship_gets_client_and_open_status(): void
    {
        $client = User::factory()->create();

        $job = $client->postedJobs()->create([
            'title' => 'Build a landing page',
            'description' => 'One-page site',
            'budget_minor' => 5000000,
        ]);

        $this->assertSame($client->id, $job->client_id);
        $this->assertSame(JobStatus::Open, $job->refresh()->status);
    }

    public function test_job_status_and_client_cannot_be_mass_assigned(): void
    {
        $job = new Job(['title' => 'T', 'status' => 'completed', 'client_id' => 999]);

        $this->assertNull($job->client_id);
        $this->assertNull($job->status);
    }

    public function test_user_cannot_make_themselves_suspended_or_active_by_mass_assignment(): void
    {
        $user = User::create([
            'name' => 'Ada',
            'email' => 'ada@example.com',
            'password' => 'secret123',
            'account_type' => 'individual',
            'status' => 'suspended',
        ]);

        $this->assertSame(UserStatus::Active, $user->refresh()->status);
    }

    public function test_password_is_hashed_automatically(): void
    {
        $user = User::factory()->create(['password' => 'secret123']);

        $this->assertNotSame('secret123', $user->password);
        $this->assertTrue(Hash::check('secret123', $user->password));
    }

    public function test_user_can_save_and_unsave_a_job(): void
    {
        $user = User::factory()->create();
        $job = Job::factory()->create();

        $user->savedJobs()->toggle([$job->id]);
        $this->assertCount(1, $user->fresh()->savedJobs);

        $user->savedJobs()->toggle([$job->id]);
        $this->assertCount(0, $user->fresh()->savedJobs);
    }

    public function test_same_job_cannot_be_saved_twice(): void
    {
        $user = User::factory()->create();
        $job = Job::factory()->create();

        $user->savedJobs()->attach($job->id);

        $this->expectException(UniqueConstraintViolationException::class);
        $user->savedJobs()->attach($job->id);
    }

    public function test_provider_cannot_send_two_proposals_on_one_job(): void
    {
        $job = Job::factory()->create();
        $provider = User::factory()->create();

        Proposal::factory()->for($job)->for($provider, 'provider')->create();

        $this->expectException(UniqueConstraintViolationException::class);
        Proposal::factory()->for($job)->for($provider, 'provider')->create();
    }

    public function test_user_with_jobs_cannot_be_hard_deleted(): void
    {
        $job = Job::factory()->create();

        $this->expectException(QueryException::class);
        $job->client->forceDelete();
    }

    public function test_deleting_a_user_only_soft_deletes(): void
    {
        $user = User::factory()->create();

        $user->delete();

        $this->assertSoftDeleted($user);
    }

    public function test_provider_state_creates_a_provider_profile(): void
    {
        $user = User::factory()->provider()->create();

        $this->assertNotNull($user->providerProfile);
    }

    public function test_reference_seeders_can_run_twice_without_duplicates(): void
    {
        $this->seed(CategorySeeder::class);
        $first = Category::count();

        $this->seed(CategorySeeder::class);

        $this->assertGreaterThan(0, $first);
        $this->assertSame($first, Category::count());
    }
}