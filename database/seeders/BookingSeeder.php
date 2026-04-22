<?php

namespace Database\Seeders;

use App\Models\Booking;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BookingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Booking::updateOrCreate([
            'name' => 'John Doe',
            'email' => 'qDgQo@example.com',
            'phone' => '1234567890',
            'address' => '123 Main St, City',
            'report' => [
                ['question' => 'How are you feeling today?', 'answer' => "I'm not feeling well"],
                ['question' => 'Do you have any symptoms?', 'answer' => 'yes'],
                ['question' => 'what you like to do?', 'answer' => ['reading', 'traveling', 'cooking']],
            ],

        ]);
    }
}
