<?php

namespace Tests\Feature;

use App\Mail\ContactFormMail;
use App\Mail\QuestionnaireSubmitted;
use App\Models\EmailConfiguration;
use App\Models\User;
use App\Providers\AppServiceProvider;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Testing\TestResponse;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class EmailConfigurationTest extends TestCase
{
    use RefreshDatabase;

    private EmailConfiguration $configuration;

    protected function setUp(): void
    {
        parent::setUp();

        Gate::before(fn (): bool => true);
        $this->actingAs(User::factory()->create());

        $this->configuration = EmailConfiguration::create([
            'username' => 'clinic@example.com',
            'password' => 'secret-app-password',
            'email' => 'clinic@example.com',
        ]);
    }

    public function test_password_is_encrypted_in_the_database_and_usable_by_the_mailer(): void
    {
        $this->assertStringNotContainsString('secret-app-password', $this->storedPassword());

        (new AppServiceProvider($this->app))->boot();

        $this->assertSame('secret-app-password', config('mail.mailers.smtp.password'));
    }

    public function test_app_still_boots_with_env_values_when_the_password_cannot_be_decrypted(): void
    {
        config(['mail.mailers.smtp.password' => 'from-env']);
        DB::table('email_configurations')->update(['password' => 'plain text']);

        (new AppServiceProvider($this->app))->boot();

        $this->assertSame('from-env', config('mail.mailers.smtp.password'));
    }

    public function test_migration_encrypts_and_restores_existing_passwords(): void
    {
        DB::table('email_configurations')->update(['password' => 'old plain password']);
        $migration = require collect(glob(database_path('migrations/*_encrypt_password_on_email_configurations_table.php')))->sole();

        $migration->up();
        $migration->up();

        $this->assertStringNotContainsString('old plain password', $this->storedPassword());
        $this->assertSame('old plain password', $this->configuration->fresh()->password);

        $migration->down();

        $this->assertSame('old plain password', $this->storedPassword());
    }

    public function test_admin_page_does_not_show_the_password(): void
    {
        $this->get(route('email-configuration.index'))
            ->assertOk()
            ->assertSee('clinic@example.com')
            ->assertDontSee('secret-app-password');
    }

    public function test_blank_password_keeps_the_saved_one(): void
    {
        $this->update(['username' => 'new@example.com', 'password' => ''])->assertSessionHasNoErrors();

        $this->configuration->refresh();
        $this->assertSame('new@example.com', $this->configuration->username);
        $this->assertSame('secret-app-password', $this->configuration->password);
    }

    public function test_new_password_replaces_the_saved_one(): void
    {
        $this->update(['password' => 'new-password'])->assertSessionHasNoErrors();

        $this->assertSame('new-password', $this->configuration->fresh()->password);
    }

    public function test_password_is_required_when_none_is_saved(): void
    {
        DB::table('email_configurations')->update(['password' => null]);

        $this->update(['password' => ''])->assertSessionHasErrors('password');
    }

    #[DataProvider('invalidFields')]
    public function test_invalid_values_are_rejected(string $field, string $value): void
    {
        $this->update([$field => $value])->assertSessionHasErrors($field);

        $this->assertSame('clinic@example.com', $this->configuration->fresh()->{$field});
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function invalidFields(): array
    {
        return [
            'blank username' => ['username', ''],
            'blank email' => ['email', ''],
            'invalid email' => ['email', 'not-an-email'],
        ];
    }

    public function test_replies_go_to_the_visitor(): void
    {
        $payload = [
            'name' => 'Asha Rai',
            'email' => 'asha@example.com',
            'phone' => '9811111111',
            'address' => 'Kathmandu',
            'subject' => 'Hello',
            'message' => 'A question.',
            'report' => [],
        ];

        (new ContactFormMail($payload))->assertHasReplyTo('asha@example.com', 'Asha Rai');
        (new QuestionnaireSubmitted($payload))->assertHasReplyTo('asha@example.com', 'Asha Rai');
    }

    /**
     * @param  array<string, string>  $overrides
     */
    private function update(array $overrides): TestResponse
    {
        return $this->post(route('email-configuration.update', $this->configuration), array_merge([
            'username' => 'clinic@example.com',
            'email' => 'clinic@example.com',
        ], $overrides));
    }

    private function storedPassword(): string
    {
        return DB::table('email_configurations')->value('password');
    }
}
