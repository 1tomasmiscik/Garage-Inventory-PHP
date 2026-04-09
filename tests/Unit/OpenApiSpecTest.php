<?php

namespace Tests\Unit;

use App\Http\Controllers\OpenApiController;
use Tests\TestCase;

class OpenApiSpecTest extends TestCase
{
    public function test_spec_contains_expected_openapi_version(): void
    {
        $controller = app(OpenApiController::class);
        $response = $controller->spec();
        $this->assertSame(200, $response->getStatusCode());

        $payload = $response->getData(true);
        $this->assertSame('3.0.3', $payload['openapi'] ?? null);
        $this->assertArrayHasKey('info', $payload);
        $this->assertArrayHasKey('paths', $payload);
    }
}
