<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Administrator',
            'username' => 'admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('admin123'),
            'photo_profile' => 'admin.jpg',
            'short_bio' => 'Administrator Website',
            'role' => 'admin'
        ]);

        // User Sendi
        User::create([
            'name' => 'Sendi',
            'username' => 'sendi',
            'email' => 'sendi@example.com',
            'password' => Hash::make('password123'),
            'photo_profile' => 'profile.jpg',
            'short_bio' => 'Web Developer & Student',
            'role' => 'user'
        ]);
    }
}