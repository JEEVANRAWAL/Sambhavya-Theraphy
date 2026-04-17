<?php

namespace Database\Seeders;

use App\Models\Contact;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ContactSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Contact::updateOrCreate(
            [
                'name' => 'John Doe',
                'email' => 'KkN3o@example.com',
                'phone' => '1234567890',
                'subject' => 'Inquiry about services',
                'message' => 'Hello, I would like to know more about your services. Please get back to me at your earliest convenience. Thank you!',
            ]
        );
    }
}
