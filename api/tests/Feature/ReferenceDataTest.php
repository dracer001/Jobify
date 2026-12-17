<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ReferenceDataTest extends TestCase
{
    use RefreshDatabase;

    public static function referenceEndpoints(): array
    {
        return [
            'categories' => ['/api/categories', Category::class],
            'skills' => ['/api/skills', Skill::class],
        ];
    }

    #[DataProvider('referenceEndpoints')]
    public function test_guests_are_rejected(string $url): void
    {
        $this->getJson($url)->assertUnauthorized();
    }

    #[DataProvider('referenceEndpoints')]
    public function test_signed_in_users_get_the_list_sorted_by_name(string $url, string $model): void
    {
        $model::forceCreate(['name' => 'Writing', 'slug' => 'writing']);
        $model::forceCreate(['name' => 'Design', 'slug' => 'design']);
        $model::forceCreate(['name' => 'Development', 'slug' => 'development']);

        Sanctum::actingAs(User::factory()->create());

        $this->getJson($url)
            ->assertOk()
            ->assertJsonCount(3, 'data')
            ->assertJsonStructure(['data' => [['id', 'name', 'slug']]])
            ->assertJsonPath('data.0.name', 'Design')
            ->assertJsonPath('data.1.name', 'Development')
            ->assertJsonPath('data.2.name', 'Writing');
    }
}