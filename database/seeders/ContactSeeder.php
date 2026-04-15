<?php

namespace Database\Seeders;

use App\Models\Contact;
use Illuminate\Database\Seeder;

class ContactSeeder extends Seeder
{
    public function run(): void
    {
        $contacts = [
            ['user_id' => 2, 'contact_type' => 'WhatsApp', 'contact_value' => '081953586929', 'is_public' => true],
            ['user_id' => 2, 'contact_type' => 'Email', 'contact_value' => 'sendi@example.com', 'is_public' => true],
            ['user_id' => 2, 'contact_type' => 'Instagram', 'contact_value' => '@sendi_dev', 'is_public' => true],
        ];

        foreach ($contacts as $contact) {
            Contact::create($contact);
        }
    }
}