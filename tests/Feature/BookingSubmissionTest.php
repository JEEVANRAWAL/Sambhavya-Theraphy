<?php

namespace Tests\Feature;

use App\Mail\QuestionnaireSubmitted;
use App\Models\Booking;
use App\Models\Organization;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class BookingSubmissionTest extends TestCase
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

        Mail::fake();
    }

    public function test_booking_is_saved_with_single_multiple_and_empty_answers(): void
    {
        $data = $this->bookingData();

        $this->postJson(route('web.booking.store'), $data)->assertOk();

        $booking = Booking::firstOrFail();
        $this->assertSame('Asha Rai', $booking->name);
        $this->assertSame('individual', $booking->booking_type);
        $this->assertEquals($data['report'], $booking->report);

        Mail::assertSent(QuestionnaireSubmitted::class, function (QuestionnaireSubmitted $mail): bool {
            $mail->assertSeeInHtml('Stress');

            return true;
        });
    }

    public function test_address_and_booking_type_are_optional(): void
    {
        $this->postJson(route('web.booking.store'), $this->bookingData(['address' => '', 'booking_type' => null]))
            ->assertOk();

        $this->assertSame('', Booking::firstOrFail()->address);
    }

    #[DataProvider('invalidFields')]
    public function test_invalid_details_are_rejected(string $field, mixed $value): void
    {
        $this->postJson(route('web.booking.store'), $this->bookingData([$field => $value]))
            ->assertUnprocessable()
            ->assertJsonValidationErrors($field);

        $this->assertSame(0, Booking::count());
        Mail::assertNothingSent();
    }

    /**
     * @return array<string, array{string, mixed}>
     */
    public static function invalidFields(): array
    {
        return [
            'missing name' => ['name', ''],
            'invalid email' => ['email', 'not-an-email'],
            'short phone' => ['phone', '123'],
            'long phone' => ['phone', str_repeat('9', 21)],
            'missing report' => ['report', null],
        ];
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function bookingData(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Asha Rai',
            'email' => 'asha@example.com',
            'phone' => '+977 9811111111',
            'address' => 'Kathmandu',
            'booking_type' => 'individual',
            'report' => [
                ['question' => 'How are you?', 'answer' => 'Fine'],
                ['question' => 'What brings you here?', 'answer' => ['Stress', 'Sleep']],
                ['question' => 'Anything else?', 'answer' => null],
            ],
        ], $overrides);
    }
}
