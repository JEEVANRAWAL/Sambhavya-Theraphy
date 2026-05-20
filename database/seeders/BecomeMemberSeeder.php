<?php

namespace Database\Seeders;

use App\Models\BecomeMember;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BecomeMemberSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        BecomeMember::truncate();
        BecomeMember::create([
            'button_text' => 'Join Us',
            'button_link' => 'https://example.com/join',
        ]);
    }
}
