<?php

namespace Database\Seeders;

use App\Models\Questionary;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class QuestionarySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Questionary::updateOrCreate([
            'label' => 'mental health',
            'title' => 'How are you feeling today?',
            'sub' => 'Select the option that best describes your current emotional state.',
            'type' => 'single',
            'required' => true,
            'options' => [
                ['text' => "I'm not feeling well"],
                ['text' => 'Sad'],
                ['text' => 'Anxious'],
                ['text' => 'Angry'],
                ['text' => 'Neutral'],
            ],
        ]);
    }
}
