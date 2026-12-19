<?php

namespace Tests\Feature;

use App\Models\HomepageSectionInfo;
use App\Models\Organization;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomepageConsultationSectionTest extends TestCase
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

    public function test_homepage_shows_default_consultation_content_when_not_configured(): void
    {
        $response = $this->get(route('home.index'));

        $response->assertOk();
        $response->assertSee('Book a Consultation');
        $response->assertSee('Free Consultation - Begin Your Sambhavya Journey');
        $response->assertSee('Open map');
    }

    public function test_homepage_shows_consultation_content_from_admin(): void
    {
        HomepageSectionInfo::create([
            'section_name' => 'consultation',
            'title' => 'Talk To Us',
            'sub_title' => 'Your Custom Consultation Heading',
            'description' => 'A custom consultation description.',
            'button_text' => 'Find Us',
        ]);

        $response = $this->get(route('home.index'));

        $response->assertOk();
        $response->assertSee('Talk To Us');
        $response->assertSee('Your Custom Consultation Heading');
        $response->assertSee('A custom consultation description.');
        $response->assertSee('Find Us');
        $response->assertDontSee('Free Consultation - Begin Your Sambhavya Journey');
    }

    public function test_homepage_falls_back_per_field_when_optional_fields_are_empty(): void
    {
        HomepageSectionInfo::create([
            'section_name' => 'consultation',
            'title' => 'Talk To Us',
        ]);

        $response = $this->get(route('home.index'));

        $response->assertOk();
        $response->assertSee('Talk To Us');
        $response->assertSee('Free Consultation - Begin Your Sambhavya Journey');
        $response->assertSee('Open map');
    }
}
