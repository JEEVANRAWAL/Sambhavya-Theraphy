<?php

namespace Tests\Feature;

use App\Models\HomepageSectionInfo;
use App\Models\Organization;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class FunnelHeadingTest extends TestCase
{
    use RefreshDatabase;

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
    }

    public function test_funnel_shows_default_heading_when_not_configured(): void
    {
        $this->get(route('web.funnel.index'))
            ->assertOk()
            ->assertSee('Sambhavya Questionaire');
    }

    public function test_admin_can_set_and_update_the_funnel_heading(): void
    {
        Gate::before(fn (): bool => true);
        $this->actingAs(User::factory()->create());

        $this->get(route('homepage-section-info.create'))
            ->assertOk()
            ->assertSee('value="questionnaire"', false);

        $this->post(route('homepage-section-info.store'), [
            'section_name' => 'questionnaire',
            'title' => 'Find Your Therapist',
        ])->assertRedirect(route('homepage-section-info.index'));

        $this->get(route('web.funnel.index'))
            ->assertOk()
            ->assertSee('Find Your Therapist')
            ->assertDontSee('Sambhavya Questionaire');

        $sectionInfo = HomepageSectionInfo::where('section_name', 'questionnaire')->firstOrFail();

        $this->post(route('homepage-section-info.update', $sectionInfo), [
            'title' => 'Wellness Check',
        ])->assertRedirect(route('homepage-section-info.index'));

        $this->get(route('web.funnel.index'))
            ->assertOk()
            ->assertSee('Wellness Check')
            ->assertDontSee('Find Your Therapist');
    }
}
