<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_landing_page_is_available(): void
    {
        $response = $this->get('/');

        $response->assertOk()->assertSee('Product Integration Platform');
    }

    public function test_health_endpoint_returns_application_status(): void
    {
        $response = $this->getJson('/healthz');

        $response->assertOk()
            ->assertJsonStructure([
                'status',
                'service',
                'environment',
                'timestamp',
            ])
            ->assertJson([
                'status' => 'ok',
            ]);
    }
}
