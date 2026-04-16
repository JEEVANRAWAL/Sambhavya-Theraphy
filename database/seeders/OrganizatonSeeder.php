<?php

namespace Database\Seeders;

use App\Models\Organization;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OrganizatonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Organization::updateOrCreate([
            'name' => 'Nepal Adventure Guide',
            'address' => 'Putalisdak-28, kathmandu',
            'phone' => '9851325781',
            'alt_phone' => '9851325781',
            'whatsapp_phone' => '9851325781',
            'email' => 'info@nepaladventureguide.com',
            'facebook' => '',
            'linkedIn' => '',
            'instagram' => '',
            'twitter' => '',
        ]);
    }
}
