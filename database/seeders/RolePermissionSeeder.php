<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    /**
     * Every admin section and the actions it supports.
     *
     * Permissions are named `{action}_{section}`, e.g. `edit_blog`, and are
     * checked with `can:` on the admin routes and `@can` in the admin views.
     *
     * @var array<string, array<int, string>>
     */
    public const SECTIONS = [
        'hero_section' => ['view', 'edit'],
        'banner_section' => ['view', 'edit'],
        'homepage_section_info' => ['view', 'add', 'edit', 'delete'],
        'about_section' => ['view', 'edit'],
        'qualified_therapist' => ['view', 'edit'],
        'why_choose_us' => ['view', 'edit'],
        'services_blog' => ['view', 'add', 'edit', 'delete'],
        'how_we_work_step' => ['view', 'add', 'edit', 'delete'],
        'testimonial' => ['view', 'add', 'edit', 'delete'],
        'tag' => ['view', 'add', 'edit', 'delete'],
        'blog' => ['view', 'add', 'edit', 'delete'],
        'organization' => ['view', 'edit'],
        'publication' => ['view', 'add', 'edit', 'delete'],
        'report' => ['view', 'add', 'edit', 'delete'],
        'resource_category' => ['view', 'add', 'edit', 'delete'],
        'resource' => ['view', 'add', 'edit', 'delete'],
        'quicklink' => ['view', 'add', 'edit', 'delete'],
        'resource_quicklink' => ['view', 'add', 'edit', 'delete'],
        'become_member' => ['view', 'edit'],
        'department' => ['view', 'add', 'edit', 'delete'],
        'team' => ['view', 'add', 'edit', 'delete'],
        'theraphy_type' => ['view', 'add', 'edit', 'delete'],
        'notice' => ['view', 'add', 'edit', 'delete'],
        'album' => ['view', 'add', 'edit', 'delete'],
        'gallery' => ['view', 'add', 'delete'],
        'video' => ['view', 'add', 'delete'],
        'contact' => ['view'],
        'questionary' => ['view', 'edit'],
        'booking' => ['view', 'delete', 'export'],
        'email_configuration' => ['view', 'edit'],
        'user' => ['view', 'add', 'edit', 'delete'],
    ];

    /**
     * Sections an Editor may never touch.
     *
     * @var array<int, string>
     */
    private const EDITOR_DENIED_SECTIONS = [
        'contact',
        'questionary',
        'booking',
        'email_configuration',
        'user',
    ];

    /**
     * Sections an Admin may never touch.
     *
     * @var array<int, string>
     */
    private const ADMIN_DENIED_SECTIONS = [
        'user',
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach (self::allPermissions() as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach (UserRole::cases() as $role) {
            Role::findOrCreate($role->value, 'web')
                ->syncPermissions(self::permissionsFor($role));
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    /**
     * Get every permission name derived from the section map.
     *
     * @return array<int, string>
     */
    public static function allPermissions(): array
    {
        $permissions = [];

        foreach (self::SECTIONS as $section => $actions) {
            foreach ($actions as $action) {
                $permissions[] = "{$action}_{$section}";
            }
        }

        return $permissions;
    }

    /**
     * Get the permissions granted to the given role.
     *
     * @return array<int, string>
     */
    public static function permissionsFor(UserRole $role): array
    {
        $permissions = [];

        foreach (self::SECTIONS as $section => $actions) {
            foreach ($actions as $action) {
                if (self::grants($role, $section, $action)) {
                    $permissions[] = "{$action}_{$section}";
                }
            }
        }

        return $permissions;
    }

    /**
     * Determine whether a role is granted a single section action.
     */
    private static function grants(UserRole $role, string $section, string $action): bool
    {
        return match ($role) {
            UserRole::SuperAdmin => true,
            UserRole::Admin => ! in_array($section, self::ADMIN_DENIED_SECTIONS, true),
            UserRole::Editor => ! in_array($section, self::EDITOR_DENIED_SECTIONS, true)
                && ! in_array($action, ['delete', 'export'], true),
        };
    }
}
