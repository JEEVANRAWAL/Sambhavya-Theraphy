<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RolePermissionSeeder::class,
            UserSeeder::class,
            // AboutSeeder::class,
            // HerosectionSeeder::class,
            // WhyChooseUsSeeder::class,
            // BannerSectionSeeder::class,
            // TeamSeeder::class,
            // QuestionarySeeder::class,
            // BookingSeeder::class,
            // ContactSeeder::class,
            // DepartmentSeeder::class,
            // OrganizatonSeeder::class,
            // TheraphyTypeSeeder::class,
            // QualifiedTherapySeeder::class,
            // EmailConfigurationSeeder::class,
            // BecomeMemberSeeder::class,
        ]);
    }
}
