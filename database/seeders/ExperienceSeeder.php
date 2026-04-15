<?php

namespace Database\Seeders;

use App\Models\Experience;
use Illuminate\Database\Seeder;

class ExperienceSeeder extends Seeder
{
    public function run(): void
    {
        Experience::create([
            'user_id' => 2,
            'position_title' => 'Web Developer',
            'organization_name' => 'PT Tech Solution',
            'start_date' => '2023-01-01',
            'end_date' => null,
            'is_current' => true,
            'description' => 'Mengembangkan aplikasi web perusahaan'
        ]);

        Experience::create([
            'user_id' => 2,
            'position_title' => 'Intern Developer',
            'organization_name' => 'Startup Digital',
            'start_date' => '2021-01-01',
            'end_date' => '2023-12-31',
            'is_current' => false,
            'description' => 'Magang sebagai developer junior'
        ]);
    }
}