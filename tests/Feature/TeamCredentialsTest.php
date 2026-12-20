<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Organization;
use App\Models\Team;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TeamCredentialsTest extends TestCase
{
    use RefreshDatabase;

    private Department $department;

    protected function setUp(): void
    {
        parent::setUp();

        Organization::create([
            'name' => 'Sambhavya',
            'address' => 'Kathmandu',
            'phone' => '9800000000',
            'alt_phone' => '9800000001',
            'whatsapp_phone' => '9800000002',
            'email' => 'info@example.com',
        ]);

        $this->department = Department::forceCreate(['name' => 'Psychiatry']);

        Storage::fake('public');
        Gate::before(fn (): bool => true);
        $this->actingAs(User::factory()->create());
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function teamData(array $overrides = []): array
    {
        return array_merge([
            'department_id' => $this->department->id,
            'name' => 'Asha Rai',
            'email' => 'asha@example.com',
            'phone' => '9811111111',
        ], $overrides);
    }

    public function test_credentials_are_saved_and_shown_on_the_website(): void
    {
        $this->post(route('team.store'), $this->teamData([
            'image' => UploadedFile::fake()->create('asha.jpg', 10, 'image/jpeg'),
            'nmc_no' => '12345',
            'qualifications' => 'MBBS, MD Psychiatry',
        ]))->assertSessionHasNoErrors()->assertRedirect(route('team.index'));

        $this->get(route('web.team.show', Team::firstOrFail()))
            ->assertOk()
            ->assertSeeInOrder(['asha@example.com', '9811111111', 'NMC No.', '12345', 'Qualifications', 'MBBS, MD Psychiatry']);
    }

    public function test_credentials_are_optional_and_hidden_when_empty(): void
    {
        $this->post(route('team.store'), $this->teamData([
            'image' => UploadedFile::fake()->create('asha.jpg', 10, 'image/jpeg'),
            'nmc_no' => '',
            'qualifications' => '',
        ]))->assertSessionHasNoErrors()->assertRedirect(route('team.index'));

        $this->get(route('web.team.show', Team::firstOrFail()))
            ->assertOk()
            ->assertSee('asha@example.com')
            ->assertDontSee('NMC No.')
            ->assertDontSee('Qualifications');
    }

    public function test_credentials_can_be_updated_independently(): void
    {
        $team = Team::create($this->teamData(['image' => 'storage/teams/asha.jpg', 'nmc_no' => '12345']));

        $this->get(route('team.edit', $team))->assertOk()->assertSee('value="12345"', false);

        $this->post(route('team.update', $team), $this->teamData([
            'nmc_no' => '',
            'qualifications' => 'MA Psychology',
        ]))->assertSessionHasNoErrors()->assertRedirect(route('team.index'));

        $this->get(route('web.team.show', $team))
            ->assertOk()
            ->assertSee('MA Psychology')
            ->assertDontSee('NMC No.');
    }

    public function test_email_and_phone_are_optional_and_hidden_when_empty(): void
    {
        foreach (['Asha Rai', 'Bina Rai'] as $name) {
            $this->post(route('team.store'), $this->teamData([
                'name' => $name,
                'image' => UploadedFile::fake()->create('expert.jpg', 10, 'image/jpeg'),
                'email' => '',
                'phone' => '',
            ]))->assertSessionHasNoErrors()->assertRedirect(route('team.index'));
        }

        $this->assertSame(2, Team::whereNull('email')->whereNull('phone')->count());

        $this->get(route('team.index'))->assertOk()->assertSee('Bina Rai');

        $this->get(route('web.team.show', Team::firstOrFail()))
            ->assertOk()
            ->assertDontSee('<span>Email</span>', false)
            ->assertDontSee('<span>Phone Number</span>', false);
    }

    public function test_email_and_phone_can_be_cleared_on_update(): void
    {
        $team = Team::create($this->teamData(['image' => 'storage/teams/asha.jpg']));

        $this->post(route('team.update', $team), $this->teamData(['email' => '', 'phone' => '']))
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('team.index'));

        $this->assertNull($team->refresh()->email);
        $this->assertNull($team->phone);
    }

    public function test_email_must_still_be_valid_and_unique_when_given(): void
    {
        Team::create($this->teamData(['image' => 'storage/teams/asha.jpg']));

        $this->post(route('team.store'), $this->teamData())->assertSessionHasErrors('email');
        $this->post(route('team.store'), $this->teamData(['email' => 'not-an-email']))->assertSessionHasErrors('email');
    }
}
