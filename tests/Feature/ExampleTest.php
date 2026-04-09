<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_the_application_returns_a_successful_response(): void
    {
        // Use health check that doesn't require database
        $response = $this->get('/up');

        $response->assertStatus(200);
    }
}
