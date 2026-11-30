<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class SchemaTest extends TestCase
{
    use RefreshDatabase;

    public function test_tables_have_the_columns_we_designed(): void
    {
        $expected = [
            'users' => ['name', 'email', 'password', 'account_type', 'status', 'deleted_at'],
            'categories' => ['name', 'slug'],
            'skills' => ['name', 'slug'],
            'provider_profiles' => ['user_id', 'headline', 'hourly_rate_minor', 'is_available'],
            'jobs' => [
                'client_id', 'provider_id', 'category_id', 'title', 'description',
                'budget_minor', 'currency', 'deadline_on', 'status',
                'awarded_at', 'completed_at', 'deleted_at',
            ],
            'saved_jobs' => ['user_id', 'job_id'],
            'proposals' => ['job_id', 'provider_id', 'price_minor', 'delivery_days', 'message', 'status'],
            'reviews' => ['job_id', 'reviewer_id', 'reviewee_id', 'rating', 'comment'],
        ];

        foreach ($expected as $table => $columns) {
            $missing = array_diff($columns, Schema::getColumnListing($table));

            $this->assertSame([], $missing, "Table {$table} is missing: " . implode(', ', $missing));
        }
    }

    public function test_queue_table_was_renamed_to_avoid_clashing_with_jobs(): void
    {
        $this->assertTrue(Schema::hasTable('queue_jobs'));
        $this->assertTrue(Schema::hasTable('jobs'));
    }
}