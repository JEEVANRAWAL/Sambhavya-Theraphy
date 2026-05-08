<?php

namespace Database\Seeders;

use App\Models\Hero_section;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class HerosectionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Hero_section::truncate();
        Hero_section::updateOrCreate(['hero_eyebrow' => 'Trusted by 6M+ people worldwide'],[
            'hero_eyebrow' => 'Trusted by 6M+ people worldwide',
            'hero_heading' => 'You deserve to be happy.',
            'highlighted_doctor' => [
                [
                    'name' => 'Dr. John Doe',
                    'position' => 'Licensed Professional Counselor',
                    'expertise' => 'Anxiety, Depression, Trauma',
                ]
            ]
        ]);
    }
}
