<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Organization;
use App\Models\User;
use App\Models\Why_choose_us;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class AdminPanelSmokeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);

        // The Why Choose Us and Organization pages read their single record
        // unconditionally, so both have to exist before they can be rendered.
        Why_choose_us::create([
            'heading' => 'Why Choose Us',
            'description' => 'Because we care.',
            'content' => [],
        ]);

        Organization::create([
            'name' => 'Sambhavya',
            'address' => 'Kathmandu',
            'phone' => '9800000000',
            'alt_phone' => '9800000001',
            'whatsapp_phone' => '9800000002',
            'email' => 'info@example.com',
        ]);
    }

    /**
     * Every parameterless admin GET route, so each page is really rendered.
     *
     * @return array<int, string>
     */
    private function adminPageUris(): array
    {
        return collect(Route::getRoutes())
            ->filter(fn ($route) => in_array('GET', $route->methods(), true))
            ->filter(fn ($route) => str_starts_with($route->uri(), 'admin/'))
            ->reject(fn ($route) => str_contains($route->uri(), '{'))
            ->map(fn ($route) => $route->uri())
            ->unique()
            ->values()
            ->all();
    }

    public function test_every_admin_page_renders_or_is_refused_for_each_role(): void
    {
        $uris = $this->adminPageUris();

        $this->assertNotEmpty($uris, 'No admin pages were discovered.');

        $failures = [];

        foreach (UserRole::cases() as $role) {
            $user = User::factory()->role($role)->create();

            foreach ($uris as $uri) {
                $status = $this->actingAs($user)->get("/{$uri}")->getStatusCode();

                if (! in_array($status, [200, 403], true)) {
                    $failures[] = "{$role->value} got {$status} from /{$uri}";
                }
            }
        }

        $this->assertSame([], $failures, implode("\n", $failures));
    }

    public function test_the_sidebar_hides_sections_an_editor_cannot_open(): void
    {
        $response = $this->actingAs(User::factory()->role(UserRole::Editor)->create())
            ->get(route('dashboard'))
            ->assertOk();

        $response->assertSee(route('blog.index'));
        $response->assertDontSee(route('email-configuration.index'));
        $response->assertDontSee(route('contact.index'));
        $response->assertDontSee(route('booking.index'));
        $response->assertDontSee(route('funnel-category.index'));
        $response->assertDontSee(route('user.index'));
    }

    public function test_the_sidebar_shows_user_management_only_to_a_super_admin(): void
    {
        $this->actingAs(User::factory()->role(UserRole::SuperAdmin)->create())
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee(route('user.index'));

        $this->actingAs(User::factory()->role(UserRole::Admin)->create())
            ->get(route('dashboard'))
            ->assertOk()
            ->assertDontSee(route('user.index'));
    }
}
