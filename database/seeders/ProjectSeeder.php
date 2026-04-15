<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        Project::create([
            'user_id' => 2,
            'project_title' => 'Aplikasi Kasir',
            'project_type' => 'Web App',
            'client_name' => 'Toko Maju Jaya',
            'role' => 'Fullstack Developer',
            'start_date' => '2024-01-01',
            'end_date' => '2024-03-30',
            'is_ongoing' => false,
            'description' => 'Aplikasi kasir berbasis web dengan fitur laporan transaksi',
            'technologies' => 'PHP, CSS, JavaScript, MySQL',
            'project_url' => '#',
            'github_url' => '#',
            'thumbnail' => 'kasir.jpg'
        ]);
    }
}