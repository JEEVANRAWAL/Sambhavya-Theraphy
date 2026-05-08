<?php

namespace Database\Seeders;

use App\Models\Banner_section;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BannerSectionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Banner_section::truncate();
        Banner_section::updateOrCreate(['banner_heading' => 'Take The First Step Towards A Balanced & Fulfilling Life.'],[
            'banner_heading' => 'Take The First Step Towards A Balanced & Fulfilling Life.',
            'banner_content' => 'With a team of highly qualified psychologists, we offer effective therapy tailored to your needs. Trust us to support you every step of the way.',
        ]);
    }
}
