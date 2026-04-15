<?php

namespace Database\Seeders;

use App\Models\Skill;
use Illuminate\Database\Seeder;

class SkillSeeder extends Seeder
{
    public function run(): void
    {
        $skills = [
            ['user_id' => 2, 'skill_name' => 'HTML', 'proficiency_level' => 50, 'category' => 'Frontend'],
            ['user_id' => 2, 'skill_name' => 'CSS', 'proficiency_level' => 50, 'category' => 'Frontend'],
            ['user_id' => 2, 'skill_name' => 'JavaScript', 'proficiency_level' => 50, 'category' => 'Frontend'],
            ['user_id' => 2, 'skill_name' => 'PHP', 'proficiency_level' => 50, 'category' => 'Backend'],
        ];

        foreach ($skills as $skill) {
            Skill::create($skill);
        }
    }
}