<?php

namespace Database\Seeders;

use App\Models\QualifiedTherapy;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class QualifiedTherapySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        QualifiedTherapy::truncate();
        QualifiedTherapy::updateOrCreate(['title' => 'Professional and qualified therapists who you can trust'],[
            'title' => 'Professional and qualified therapists who you can trust',
            'description' => "Tap into the world's largest network of qualified and experienced therapists who can help you with a range of issues including depression, anxiety, relationships, trauma, grief, and more. With our therapists, you get the same professionalism and quality you would expect from an in-office therapist, but with the ability to communicate when and how you want.",
        ]);
    }
}
