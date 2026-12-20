<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Contact;
use App\Models\Department;
use App\Models\Team;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class AdminViewEscapingTest extends TestCase
{
    use RefreshDatabase;

    private const SCRIPT = '<script>alert("xss")</script>';

    protected function setUp(): void
    {
        parent::setUp();

        Gate::before(fn (): bool => true);
        $this->actingAs(User::factory()->create());
    }

    public function test_contact_message_html_is_escaped(): void
    {
        $contact = $this->createContact(self::SCRIPT);

        $this->get(route('contact.show', $contact))
            ->assertOk()
            ->assertSee(self::SCRIPT)
            ->assertDontSee(self::SCRIPT, false);

        $this->get(route('contact.index'))
            ->assertOk()
            ->assertDontSee(self::SCRIPT, false);
    }

    public function test_contact_message_containing_json_is_shown_as_text(): void
    {
        $this->get(route('contact.show', $this->createContact('[1, 2]')))
            ->assertOk()
            ->assertSee('[1, 2]');
    }

    public function test_booking_html_is_escaped(): void
    {
        $booking = Booking::create([
            'name' => self::SCRIPT,
            'email' => 'asha@example.com',
            'phone' => '9811111111',
            'address' => self::SCRIPT,
            'report' => [['question' => 'How are you?', 'answer' => self::SCRIPT]],
        ]);

        $this->get(route('booking.show', $booking))
            ->assertOk()
            ->assertSee('How are you?')
            ->assertSee(self::SCRIPT)
            ->assertDontSee(self::SCRIPT, false);
    }

    public function test_admin_written_description_keeps_its_formatting(): void
    {
        $team = Team::create([
            'department_id' => Department::forceCreate(['name' => 'Psychiatry'])->id,
            'name' => '<b>Asha</b>',
            'image' => 'storage/teams/asha.jpg',
            'description' => '<p><strong>Experienced</strong> therapist</p>',
        ]);

        $this->get(route('team.show', $team))
            ->assertOk()
            ->assertSee('<p><strong>Experienced</strong> therapist</p>', false)
            ->assertDontSee('<b>Asha</b>', false);
    }

    private function createContact(string $message): Contact
    {
        return Contact::create([
            'name' => 'Asha Rai',
            'email' => 'asha@example.com',
            'phone' => '9811111111',
            'subject' => 'Hello',
            'message' => $message,
        ]);
    }
}
