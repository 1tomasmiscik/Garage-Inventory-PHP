<?php

namespace Tests\Unit;

use App\Http\Middleware\SetSecurityHeaders;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Tests\TestCase;

class SecurityHeadersMiddlewareTest extends TestCase
{
    public function test_middleware_adds_core_security_headers(): void
    {
        $middleware = new SetSecurityHeaders();
        $request = Request::create('/cars', 'GET');

        $response = $middleware->handle($request, function () {
            return new Response('OK', 200);
        });

        $this->assertSame('nosniff', $response->headers->get('X-Content-Type-Options'));
        $this->assertSame('DENY', $response->headers->get('X-Frame-Options'));
        $this->assertSame('1; mode=block', $response->headers->get('X-XSS-Protection'));
        $this->assertSame('strict-origin-when-cross-origin', $response->headers->get('Referrer-Policy'));

        // In testing (non-production), CSP should not be set
        $this->assertFalse($response->headers->has('Content-Security-Policy'));
    }
}
