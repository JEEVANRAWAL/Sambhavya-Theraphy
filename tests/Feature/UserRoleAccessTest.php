<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Department;
use App\Models\Theraphy_type;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserRoleAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);
    }

    private function userWithRole(UserRole $role): User
    {
        return User::factory()->role($role)->create();
    }

    public function test_guests_are_redirected_to_the_login_page(): void
    {
        $this->get(route('user.index'))->assertRedirect(route('login'));
    }

    public function test_every_role_reaches_the_dashboard(): void
    {
        foreach (UserRole::cases() as $role) {
            $this->actingAs($this->userWithRole($role))
                ->get(route('dashboard'))
                ->assertOk();
        }
    }

    public function test_super_admin_can_manage_users(): void
    {
        $superAdmin = $this->userWithRole(UserRole::SuperAdmin);
        $editor = $this->userWithRole(UserRole::Editor);

        $this->actingAs($superAdmin)
            ->get(route('user.index'))
            ->assertOk()
            ->assertSee($editor->name)
            ->assertSee(UserRole::Editor->value)
            ->assertDontSee($editor->password)
            ->assertDontSee($editor->remember_token);
    }

    public function test_the_user_detail_page_never_shows_the_password_hash(): void
    {
        $editor = $this->userWithRole(UserRole::Editor);

        $this->actingAs($this->userWithRole(UserRole::SuperAdmin))
            ->get(route('user.show', $editor))
            ->assertOk()
            ->assertSee($editor->email)
            ->assertSee(UserRole::Editor->value)
            ->assertDontSee($editor->password)
            ->assertDontSee($editor->remember_token);
    }

    public function test_admin_cannot_manage_users(): void
    {
        $admin = $this->userWithRole(UserRole::Admin);

        $this->actingAs($admin)->get(route('user.index'))->assertForbidden();
        $this->actingAs($admin)->get(route('user.add'))->assertForbidden();
        $this->actingAs($admin)->get(route('user.delete', $admin))->assertForbidden();
    }

    public function test_admin_can_reach_content_and_settings(): void
    {
        $admin = $this->userWithRole(UserRole::Admin);

        $this->actingAs($admin)->get(route('blog.add'))->assertOk();
        $this->actingAs($admin)->get(route('email-configuration.index'))->assertOk();
    }

    public function test_editor_can_create_and_edit_content(): void
    {
        $editor = $this->userWithRole(UserRole::Editor);

        $this->actingAs($editor)->get(route('blog.index'))->assertOk();
        $this->actingAs($editor)->get(route('blog.add'))->assertOk();
    }

    public function test_editor_can_view_and_save_questionnaires(): void
    {
        $editor = $this->userWithRole(UserRole::Editor);
        $therapyType = Theraphy_type::create(['name' => 'anxiety', 'label' => 'Anxiety', 'status' => true]);

        $this->actingAs($editor)->get(route('funnel-category.index'))->assertOk();
        $this->actingAs($editor)
            ->get(route('questionary.index', ['theraphy_type_id' => $therapyType->id]))
            ->assertOk();

        $this->actingAs($editor)
            ->post(route('questionary.update'), [
                'theraphyTypeId' => $therapyType->id,
                'questions' => json_encode([[
                    'label' => 'Q1',
                    'title' => 'How often do you feel anxious?',
                    'sub' => null,
                    'type' => 'single',
                    'required' => true,
                    'options' => [['text' => 'Rarely'], ['text' => 'Often']],
                ]]),
            ])
            ->assertOk();

        $this->assertDatabaseHas('questionaries', [
            'theraphy_type_id' => $therapyType->id,
            'title' => 'How often do you feel anxious?',
        ]);
    }

    public function test_editor_cannot_delete_content_that_an_admin_can_delete(): void
    {
        $department = Department::create(['name' => 'Counselling']);

        $this->actingAs($this->userWithRole(UserRole::Editor))
            ->get(route('department.delete', $department))
            ->assertForbidden();

        $this->assertDatabaseHas('departments', ['id' => $department->id]);

        $this->actingAs($this->userWithRole(UserRole::Admin))
            ->get(route('department.delete', $department))
            ->assertRedirect(route('department.index'));

        $this->assertDatabaseMissing('departments', ['id' => $department->id]);
    }

    public function test_editor_cannot_reach_restricted_sections(): void
    {
        $editor = $this->userWithRole(UserRole::Editor);

        $this->actingAs($editor)->get(route('booking.index'))->assertForbidden();
        $this->actingAs($editor)->get(route('booking.export'))->assertForbidden();
        $this->actingAs($editor)->get(route('contact.index'))->assertForbidden();
        $this->actingAs($editor)->get(route('email-configuration.index'))->assertForbidden();
        $this->actingAs($editor)->get(route('user.index'))->assertForbidden();
    }

    public function test_a_user_without_a_role_cannot_reach_any_section(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('blog.index'))->assertForbidden();
    }

    public function test_super_admin_passes_a_permission_that_is_not_seeded(): void
    {
        $this->actingAs($this->userWithRole(UserRole::SuperAdmin));

        $this->assertTrue(auth()->user()->can('some_future_permission'));
    }

    public function test_super_admin_can_create_a_user_with_a_role(): void
    {
        $this->actingAs($this->userWithRole(UserRole::SuperAdmin))
            ->post(route('user.store'), [
                'name' => 'New Editor',
                'email' => 'editor@example.com',
                'password' => 'password123',
                'password_confirmation' => 'password123',
                'role' => UserRole::Editor->value,
            ])
            ->assertRedirect(route('user.index'));

        $created = User::where('email', 'editor@example.com')->firstOrFail();

        $this->assertTrue($created->hasRole(UserRole::Editor->value));
    }

    public function test_an_unknown_role_is_rejected_when_creating_a_user(): void
    {
        $this->actingAs($this->userWithRole(UserRole::SuperAdmin))
            ->post(route('user.store'), [
                'name' => 'Sneaky',
                'email' => 'sneaky@example.com',
                'password' => 'password123',
                'password_confirmation' => 'password123',
                'role' => 'Owner',
            ])
            ->assertSessionHasErrors('role');

        $this->assertDatabaseMissing('users', ['email' => 'sneaky@example.com']);
    }

    public function test_the_role_of_the_last_super_admin_cannot_be_changed(): void
    {
        $superAdmin = $this->userWithRole(UserRole::SuperAdmin);

        $this->actingAs($superAdmin)
            ->post(route('user.update', $superAdmin), [
                'name' => $superAdmin->name,
                'email' => $superAdmin->email,
                'role' => UserRole::Editor->value,
            ])
            ->assertSessionHasErrors();

        $this->assertTrue($superAdmin->fresh()->hasRole(UserRole::SuperAdmin->value));
    }

    public function test_the_role_of_a_super_admin_can_be_changed_when_another_one_remains(): void
    {
        $superAdmin = $this->userWithRole(UserRole::SuperAdmin);
        $other = $this->userWithRole(UserRole::SuperAdmin);

        $this->actingAs($superAdmin)
            ->post(route('user.update', $other), [
                'name' => $other->name,
                'email' => $other->email,
                'role' => UserRole::Admin->value,
            ])
            ->assertRedirect(route('user.index'));

        $this->assertTrue($other->fresh()->hasRole(UserRole::Admin->value));
    }

    public function test_a_user_cannot_delete_their_own_account(): void
    {
        $superAdmin = $this->userWithRole(UserRole::SuperAdmin);

        $this->actingAs($superAdmin)
            ->get(route('user.delete', $superAdmin))
            ->assertSessionHasErrors();

        $this->assertDatabaseHas('users', ['id' => $superAdmin->id]);
    }

    public function test_a_deletable_user_is_removed(): void
    {
        $superAdmin = $this->userWithRole(UserRole::SuperAdmin);
        $editor = $this->userWithRole(UserRole::Editor);

        $this->actingAs($superAdmin)
            ->get(route('user.delete', $editor))
            ->assertRedirect(route('user.index'));

        $this->assertDatabaseMissing('users', ['id' => $editor->id]);
    }

    public function test_the_editor_role_has_no_delete_or_export_permissions(): void
    {
        $permissions = RolePermissionSeeder::permissionsFor(UserRole::Editor);

        foreach ($permissions as $permission) {
            $this->assertStringStartsNotWith('delete_', $permission);
            $this->assertStringStartsNotWith('export_', $permission);
        }
    }
}
