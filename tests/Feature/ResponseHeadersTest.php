<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ResponseHeadersTest extends TestCase
{
    use RefreshDatabase;

    public function test_security_headers_present_on_json_response(): void
    {
        $res = $this->withHeaders(['Accept' => 'application/json'])
            ->get('/cars?json=1');

        $res->assertStatus(200);
        $res->assertHeader('X-Frame-Options', 'DENY');
        $res->assertHeader('X-Content-Type-Options', 'nosniff');
        $res->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    }
}
