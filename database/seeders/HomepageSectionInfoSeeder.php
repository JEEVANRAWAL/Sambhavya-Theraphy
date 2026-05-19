<?php

namespace Database\Seeders;

use App\Models\HomepageSectionInfo;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class HomepageSectionInfoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        HomepageSectionInfo::create([[
            'section_name' => 'about_us',
            'title' => 'About Sambhavya',
            'button_text' => 'Learn More About Us',
        ],[
            'section_name' => 'why_choose_us',
            'title' => 'Why Choose Us',
            'button_text' => 'Get Your Consult',
        ],
        [
            'section_name' => 'our_services',
            'title' => 'What We Do',
            'sub_title' => 'Counseling & Therapy Services',
            'description' => 'We offer a wide range of services to meet your personal needs',
            'button_text' => 'Explore Our Services',
        ],
        [
            'section_name' => 'how_we_work',
            'title' => 'How WE Work',
            'sub_title' => 'Counseling & Therapy Services',
            'description' => 'Supporting you from consultation to care for a smooth path to mental well-being.',
        ],
        [
            'section_name' => 'testimonials',
            'title' => 'Client Testimonials',
            'sub_title' => 'What Our Clients Are Saying',
            'description' => 'Hear from our clients about their experiences',
        ],
        [
            'section_name' => 'blogs',
            'title' => 'Favourite Topics',
            'sub_title' => 'Sambhavya Blog & Resources',
            'description' => 'Your go-to source for mental health insights, tools, and advice.',
        ]]);
    }
}
