<?php

namespace Database\Seeders;

use App\Models\Why_choose_us;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class WhyChooseUsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Why_choose_us::updateOrCreate([
            'heading' => 'Why Choose Us',
            'description' => 'Discover the unparalleled benefits of choosing Sambhavya Therapy for your mental well-being. Our expert therapists, personalized treatment plans, and holistic approach ensure that you receive the highest quality care tailored to your unique needs. Experience a supportive and compassionate environment where your mental health is our top priority.',
            'image' => null,
            'content' => [
                [
                    'sub_title' => 'Expert Therapists',
                    'sub_description' => 'Our team of highly qualified and experienced therapists are dedicated to providing you with the best care possible. They specialize in various therapeutic techniques to address a wide range of mental health concerns.'
                ],
                [
                    'sub_title' => 'Personalized Treatment Plans',
                    'sub_description' => 'We understand that every individual is unique, which is why we create personalized treatment plans tailored to your specific needs and goals. Our therapists work closely with you to develop a plan that promotes healing and growth.'
                ],
                [
                    'sub_title' => 'Holistic Approach',
                    'sub_description' => 'At Sambhavya Therapy, we take a holistic approach to mental health, addressing not just the symptoms but also the underlying causes. We incorporate various therapeutic modalities to support your overall well-being.'
                ]
            ]
        ]);
    }
}
