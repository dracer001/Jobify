<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $names = [
            'Web Development', 'Mobile Apps', 'Graphic Design', 'Writing & Translation',
            'Digital Marketing', 'Video & Animation', 'Data & AI', 'Admin Support',
            'Business Consulting', 'Photography',
        ];

        $rows = collect($names)->map(fn ($name) => [
            'name' => $name,
            'slug' => Str::slug($name),
            'created_at' => now(),
            'updated_at' => now(),
        ])->all();

        Category::upsert($rows, ['slug'], ['name', 'updated_at']);
    }
}