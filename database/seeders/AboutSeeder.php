<?php

namespace Database\Seeders;

use App\Models\About;
use Illuminate\Database\Seeder;

class AboutSeeder extends Seeder
{
    public function run(): void
    {
        About::create([
            'user_id' => 2, // ID untuk Sendi
            'description' => 'Saya adalah seorang pengembang web yang antusias dan selalu belajar hal baru.',
            'professional_vision' => 'Menjadi developer sukses yang bermanfaat bagi banyak orang',
            'mission' => 'Komitmen untuk terus belajar, berbagi kebaikan',
            'location' => 'Batiatle, comenete',
            'date_of_birth' => '2008-05-12'
        ]);
    }
}