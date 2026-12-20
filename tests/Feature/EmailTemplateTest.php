<?php

namespace Tests\Feature;

use App\Mail\ContactFormMail;
use App\Mail\QuestionnaireSubmitted;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmailTemplateTest extends TestCase
{
    use RefreshDatabase;

    private const VISITOR = [
        'name' => 'Asha Rai',
        'email' => 'asha@example.com',
        'phone' => '+977 981-1111111',
    ];

    public function test_contact_email_shows_the_message_details(): void
    {
        $mail = new ContactFormMail([...self::VISITOR, 'subject' => 'Opening hours & fees', 'message' => "First line\nSecond line"]);

        $mail->assertHasSubject('New Contact Message — Asha Rai');
        $mail->assertSeeInHtml('Opening hours & fees');
        $mail->assertSeeInHtml("First line<br />\nSecond line", false);
        $mail->assertSeeInHtml('href="tel:+9779811111111"', false);
        $mail->assertSeeInHtml('href="mailto:asha@example.com?subject=Re%3A%20Opening%20hours%20%26%20fees"', false);
    }

    public function test_contact_email_escapes_visitor_html(): void
    {
        $script = '<script>alert(1)</script>';
        $mail = new ContactFormMail([...self::VISITOR, 'name' => $script, 'subject' => $script, 'message' => $script]);

        $mail->assertDontSeeInHtml($script, false);
        $mail->assertSeeInHtml($script);
        $mail->assertDontSeeInHtml('&amp;lt;script', false);
    }

    public function test_questionnaire_email_shows_every_kind_of_answer(): void
    {
        $mail = new QuestionnaireSubmitted([
            ...self::VISITOR,
            'address' => 'Kathmandu',
            'booking_type' => 'individual',
            'report' => [
                ['question' => 'How are you?', 'answer' => 'Fine'],
                ['question' => 'What brings you here?', 'answer' => ['Stress', 'Sleep']],
                ['question' => 'Anything else?', 'answer' => null],
            ],
        ]);

        $mail->assertSeeInOrderInHtml(['Kathmandu', 'Individual', 'How are you?', 'Fine', 'Stress', 'Sleep', 'Anything else?', 'Not answered']);
    }

    public function test_questionnaire_email_leaves_out_empty_optional_details(): void
    {
        $mail = new QuestionnaireSubmitted([...self::VISITOR, 'address' => '', 'booking_type' => null, 'report' => []]);

        $mail->assertDontSeeInHtml('Address');
        $mail->assertDontSeeInHtml('Therapy type');
    }
}
