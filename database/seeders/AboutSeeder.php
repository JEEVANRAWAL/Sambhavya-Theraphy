<?php

namespace Database\Seeders;

use App\Models\About;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AboutSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        About::truncate();
        About::updateOrCreate([
            'about_heading' => 'We Provide Professional, Dedicated, And Experienced Psychological Support',
            'about_content' => "It is a trusted counseling and therapy center, staffed by experienced professionals dedicated to listening, supporting, and guiding you. We believe in everyone's potential to heal and grow with the right care.",
        ]);
    }
}
