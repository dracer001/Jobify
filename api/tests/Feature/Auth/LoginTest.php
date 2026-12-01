<?php

namespace Tests\Feature\Auth;

use App\Enums\UserStatus;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_user_can_log_in_with_correct_credentials(): void
    {
        User::factory()->create(['email' => 'ada@example.com', 'password' => 'secret123']);

        $this->postJson('/api/login', ['email' => 'ada@example.com', 'password' => 'secret123'])
            ->assertOk()
            ->assertJsonStructure(['user' => ['id', 'email'], 'token']);
    }

    public function test_a_wrong_password_is_rejected(): void
    {
        User::factory()->create(['email' => 'ada@example.com', 'password' => 'secret123']);

        $this->postJson('/api/login', ['email' => 'ada@example.com', 'password' => 'wrong-password'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('email');
    }

    public function test_unknown_email_gets_the_same_response_as_a_wrong_password(): void
    {
        User::factory()->create(['email' => 'ada@example.com', 'password' => 'secret123']);

        $wrongPassword = $this->postJson('/api/login', ['email' => 'ada@example.com', 'password' => 'nope-nope'])->json();
        $unknownEmail = $this->postJson('/api/login', ['email' => 'ghost@example.com', 'password' => 'nope-nope'])->json();

        $this->assertSame($wrongPassword, $unknownEmail);
    }

    public function test_a_suspended_user_cannot_log_in(): void
    {
        User::factory()->create([
            'email' => 'ada@example.com',
            'password' => 'secret123',
            'status' => UserStatus::Suspended,
        ]);

        $this->postJson('/api/login', ['email' => 'ada@example.com', 'password' => 'secret123'])
            ->assertForbidden();
    }

    public function test_login_is_rate_limited(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->postJson('/api/login', ['email' => 'ada@example.com', 'password' => 'wrong-password']);
        }

        $this->postJson('/api/login', ['email' => 'ada@example.com', 'password' => 'wrong-password'])
            ->assertStatus(429);
    }
}