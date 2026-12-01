<?php

namespace Tests\Feature\Auth;

use App\Enums\UserStatus;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegisterTest extends TestCase
{
    use RefreshDatabase;

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Ada Okafor',
            'email' => 'ada@example.com',
            'password' => 'secret123',
            'account_type' => 'individual',
        ], $overrides);
    }

    public function test_a_visitor_can_register_and_receives_a_token(): void
    {
        $this->postJson('/api/register', $this->payload())
            ->assertCreated()
            ->assertJsonStructure(['user' => ['id', 'name', 'email', 'account_type'], 'token']);

        $this->assertDatabaseHas('users', ['email' => 'ada@example.com']);
    }

    public function test_password_is_never_returned(): void
    {
        $this->postJson('/api/register', $this->payload())
            ->assertJsonMissingPath('user.password');
    }

    public function test_email_must_be_unique(): void
    {
        User::factory()->create(['email' => 'ada@example.com']);

        $this->postJson('/api/register', $this->payload())
            ->assertUnprocessable()
            ->assertJsonValidationErrors('email');
    }

    public function test_bad_password_and_account_type_are_rejected(): void
    {
        $this->postJson('/api/register', $this->payload(['password' => '123', 'account_type' => 'admin']))
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['password', 'account_type']);
    }

    public function test_a_visitor_cannot_choose_their_own_status(): void
    {
        $this->postJson('/api/register', $this->payload(['status' => 'suspended']))
            ->assertCreated();

        $user = User::where('email', 'ada@example.com')->firstOrFail();

        $this->assertSame(UserStatus::Active, $user->status);
    }
}