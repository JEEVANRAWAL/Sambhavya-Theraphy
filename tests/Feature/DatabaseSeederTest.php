<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_runs_on_a_fresh_database(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(count(RolePermissionSeeder::allPermissions()), Permission::count());

        $superAdmin = User::where('email', 'test@example.com')->firstOrFail();

        $this->assertTrue($superAdmin->hasRole(UserRole::SuperAdmin->value));
        $this->assertTrue($superAdmin->can('view_hero_section'));
    }

    public function test_database_seeder_can_be_run_twice(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(count(RolePermissionSeeder::allPermissions()), Permission::count());
    }
}
