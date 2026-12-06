<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);
    }

    public function test_guests_cannot_view_a_profile(): void
    {
        $this->get(route('profile'))->assertRedirect(route('login'));
    }

    public function test_every_role_can_view_its_own_profile(): void
    {
        foreach (UserRole::cases() as $role) {
            $user = User::factory()->role($role)->create();

            $this->actingAs($user)
                ->get(route('profile'))
                ->assertOk()
                ->assertSee($user->name)
                ->assertSee($user->email)
                ->assertSee($role->value);
        }
    }

    public function test_a_role_without_user_permissions_still_reaches_its_profile(): void
    {
        $editor = User::factory()->role(UserRole::Editor)->create();

        // The point of the page: no view_user permission, own record still visible.
        $this->assertFalse($editor->can('view_user'));

        $this->actingAs($editor)->get(route('user.index'))->assertForbidden();
        $this->actingAs($editor)->get(route('profile'))->assertOk();
    }

    public function test_the_profile_shows_only_the_signed_in_user(): void
    {
        $viewer = User::factory()->role(UserRole::Editor)->create();
        $other = User::factory()->role(UserRole::Admin)->create(['name' => 'Someone Else']);

        $this->actingAs($viewer)
            ->get(route('profile'))
            ->assertOk()
            ->assertSee($viewer->email)
            ->assertDontSee($other->email)
            ->assertDontSee('Someone Else');
    }

    public function test_the_profile_never_renders_credentials(): void
    {
        $user = User::factory()->role(UserRole::Admin)->create();

        $this->actingAs($user)
            ->get(route('profile'))
            ->assertOk()
            ->assertDontSee($user->password)
            ->assertDontSee($user->remember_token);
    }

    public function test_a_user_with_no_role_is_told_to_ask_for_one(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('profile'))
            ->assertOk()
            ->assertSee('No role')
            ->assertSee('Ask a Super admin to assign you a role.');
    }

    public function test_the_profile_links_to_the_change_password_form(): void
    {
        $this->actingAs(User::factory()->role(UserRole::Editor)->create())
            ->get(route('profile'))
            ->assertOk()
            ->assertSee(route('change.password'));
    }
}
