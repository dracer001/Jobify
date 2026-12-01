<?php

namespace Database\Seeders;

use App\Models\Skill;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class SkillSeeder extends Seeder
{
    public function run(): void
    {
        $names = [
            'PHP', 'Laravel', 'JavaScript', 'TypeScript', 'React', 'Node.js', 'Python',
            'MySQL', 'UI/UX Design', 'Figma', 'Photoshop', 'Copywriting', 'SEO',
            'Social Media Marketing', 'Video Editing', 'WordPress', 'Flutter',
            'Data Analysis', 'Excel', 'Translation',
        ];

        $rows = collect($names)->map(fn ($name) => [
            'name' => $name,
            'slug' => Str::slug($name),
            'created_at' => now(),
            'updated_at' => now(),
        ])->all();

        Skill::upsert($rows, ['slug'], ['name', 'updated_at']);
    }
}