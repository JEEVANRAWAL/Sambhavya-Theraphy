<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $superAdmin = User::updateOrCreate([
            'email' => 'test@example.com',
        ], [
            'name' => 'Admin',
            'email' => 'test@example.com',
            'password' => Hash::make('password'),
        ]);

        $superAdmin->syncRoles(UserRole::SuperAdmin->value);
    }
}
