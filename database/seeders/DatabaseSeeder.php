<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            AboutSeeder::class,
            SkillSeeder::class,
            ExperienceSeeder::class,
            ContactSeeder::class,
            ProjectSeeder::class,
        ]);
    }
}