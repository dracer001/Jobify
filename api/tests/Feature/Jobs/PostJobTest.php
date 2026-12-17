<?php

namespace Tests\Feature\Jobs;

use App\Enums\JobStatus;
use App\Models\Category;
use App\Models\Job;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PostJobTest extends TestCase
{
    use RefreshDatabase;

    private function validPayload(array $overrides = []): array
    {
        $category = Category::forceCreate(['name' => 'Web Development', 'slug' => 'web-development']);
        $php = Skill::forceCreate(['name' => 'PHP', 'slug' => 'php']);
        $react = Skill::forceCreate(['name' => 'React', 'slug' => 'react']);

        return array_merge([
            'title' => 'Build a landing page',
            'description' => 'I need a clean one-page site for my bakery, with a contact form.',
            'category_id' => $category->id,
            'skill_ids' => [$php->id, $react->id],
            'budget_minor' => 5000000,
            'deadline_on' => now()->addWeeks(2)->toDateString(),
        ], $overrides);
    }

    public static function invalidInputs(): array
    {
        return [
            'missing title' => ['title', null, 'title'],
            'title too short' => ['title', 'abc', 'title'],
            'budget below minimum' => ['budget_minor', 99999, 'budget_minor'],
            'budget not a whole number' => ['budget_minor', '50.5', 'budget_minor'],
            'unknown category' => ['category_id', 999999, 'category_id'],
            'no skills' => ['skill_ids', [], 'skill_ids'],
            'unknown skill' => ['skill_ids', [999999], 'skill_ids.0'],
            'deadline in the past' => ['deadline_on', '2020-01-01', 'deadline_on'],
        ];
    }

    public function test_guests_cannot_post_a_job(): void
    {
        $this->postJson('/api/jobs', [])->assertUnauthorized();
    }

    public function test_a_signed_in_user_can_post_a_job(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $this->postJson('/api/jobs', $this->validPayload())
            ->assertCreated()
            ->assertJsonPath('data.title', 'Build a landing page')
            ->assertJsonPath('data.status', 'open')
            ->assertJsonPath('data.client.id', $user->id)
            ->assertJsonPath('data.category.name', 'Web Development')
            ->assertJsonCount(2, 'data.skills')
            ->assertJsonMissingPath('data.client.email');

        $this->assertDatabaseHas('jobs', ['title' => 'Build a landing page', 'client_id' => $user->id]);
        $this->assertDatabaseCount('job_skill', 2);
    }

    public function test_client_status_and_currency_cannot_be_chosen_by_the_requester(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        Sanctum::actingAs($user);

        $this->postJson('/api/jobs', $this->validPayload([
            'client_id' => $other->id,
            'status' => 'completed',
            'currency' => 'USD',
        ]))->assertCreated();

        $job = Job::firstOrFail();

        $this->assertSame($user->id, $job->client_id);
        $this->assertSame(JobStatus::Open, $job->status);
        $this->assertSame('NGN', $job->currency);
    }

    #[DataProvider('invalidInputs')]
    public function test_invalid_input_is_rejected_and_nothing_is_saved(string $field, mixed $value, string $errorKey): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->postJson('/api/jobs', $this->validPayload([$field => $value]))
            ->assertUnprocessable()
            ->assertJsonValidationErrors($errorKey);

        $this->assertDatabaseCount('jobs', 0);
    }
}