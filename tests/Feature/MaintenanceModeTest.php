<?php

namespace Tests\Feature;

use Tests\TestCase;

class MaintenanceModeTest extends TestCase
{
    protected function tearDown(): void
    {
        $this->app->maintenanceMode()->deactivate();

        parent::tearDown();
    }

    public function test_maintenance_page_is_shown_when_application_is_down(): void
    {
        $this->app->maintenanceMode()->activate([]);

        $this->get('/')
            ->assertServiceUnavailable()
            ->assertSee("We'll be back shortly", false)
            ->assertSee(config('app.name'))
            ->assertDontSee('Expected back in about');
    }

    public function test_maintenance_page_shows_expected_return_time_when_retry_is_set(): void
    {
        $this->app->maintenanceMode()->activate(['retry' => 600]);

        $this->get('/')
            ->assertServiceUnavailable()
            ->assertHeader('Retry-After', 600)
            ->assertSee('Expected back in about 10 minutes');
    }
}
