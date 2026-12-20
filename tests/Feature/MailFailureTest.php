<?php

namespace Tests\Feature;

use App\Mail\ContactFormMail;
use App\Mail\QuestionnaireSubmitted;
use App\Models\Booking;
use App\Models\Contact;
use App\Models\Organization;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Exceptions;
use Illuminate\Support\Facades\Mail;
use RuntimeException;
use Tests\TestCase;

class MailFailureTest extends TestCase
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

    public function test_contact_form_succeeds_and_logs_the_error_when_mail_fails(): void
    {
        $this->makeMailFail();

        $this->post(route('web.contact.store'), $this->contactData())
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertSame(1, Contact::count());
        Exceptions::assertReported(fn (RuntimeException $e): bool => $e->getMessage() === 'SMTP is down');
    }

    public function test_booking_succeeds_and_logs_the_error_when_mail_fails(): void
    {
        $this->makeMailFail();

        $this->postJson(route('web.booking.store'), $this->bookingData())->assertOk();

        $this->assertSame(1, Booking::count());
        Exceptions::assertReported(fn (RuntimeException $e): bool => $e->getMessage() === 'SMTP is down');
    }

    public function test_mails_are_still_sent_to_the_organization(): void
    {
        Mail::fake();

        $this->post(route('web.contact.store'), $this->contactData())->assertSessionHas('success');
        $this->postJson(route('web.booking.store'), $this->bookingData())->assertOk();

        Mail::assertSent(ContactFormMail::class, 'info@example.com');
        Mail::assertSent(QuestionnaireSubmitted::class, 'info@example.com');
    }

    private function makeMailFail(): void
    {
        Exceptions::fake();
        Mail::shouldReceive('to')->once()->andThrow(new RuntimeException('SMTP is down'));
    }

    /**
     * @return array<string, string>
     */
    private function contactData(): array
    {
        return [
            'name' => 'Asha Rai',
            'email' => 'asha@example.com',
            'phone' => '9811111111',
            'subject' => 'Hello',
            'message' => 'A question.',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function bookingData(): array
    {
        return [
            'name' => 'Asha Rai',
            'email' => 'asha@example.com',
            'phone' => '9811111111',
            'address' => 'Kathmandu',
            'report' => [['question' => 'How are you?', 'answer' => 'Fine']],
        ];
    }
}
