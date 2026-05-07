<?php

namespace Database\Seeders;

use App\Models\EmailConfiguration;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EmailConfigurationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        EmailConfiguration::truncate();
        EmailConfiguration::create([
            'username'=> 'rawaljeevan123@gmail.com',
            'password'=> 'jkru ssov pegr raaf',
            'email'=> 'rawaljeevan123@gmail.com',
        ]);
    }
}
