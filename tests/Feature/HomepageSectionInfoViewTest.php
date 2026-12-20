<?php

namespace Tests\Feature;

use App\Models\HomepageSectionInfo;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class HomepageSectionInfoViewTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Gate::before(fn (): bool => true);
        $this->actingAs(User::factory()->create());
    }

    public function test_view_hides_fields_without_a_value(): void
    {
        $sectionInfo = HomepageSectionInfo::create([
            'section_name' => 'questionnaire',
            'title' => 'Find Your Therapist',
            'sub_title' => null,
            'description' => '',
        ]);

        $this->get(route('homepage-section-info.show', $sectionInfo))
            ->assertOk()
            ->assertSee('Find Your Therapist')
            ->assertDontSee('<td>Sub_title</td>', false)
            ->assertDontSee('<td>Description</td>', false)
            ->assertDontSee('<td>Button_text</td>', false);
    }

    public function test_view_shows_fields_with_a_value(): void
    {
        $sectionInfo = HomepageSectionInfo::create([
            'section_name' => 'consultation',
            'title' => 'Talk To Us',
            'sub_title' => 'Custom sub title',
            'description' => 'Custom description',
            'button_text' => 'Find Us',
        ]);

        $this->get(route('homepage-section-info.show', $sectionInfo))
            ->assertOk()
            ->assertSeeInOrder(['<td>Sub_title</td>', 'Custom sub title'], false)
            ->assertSeeInOrder(['<td>Description</td>', 'Custom description'], false)
            ->assertSeeInOrder(['<td>Button_text</td>', 'Find Us'], false);
    }
}
