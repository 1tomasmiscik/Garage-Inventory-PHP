<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetSecurityHeaders
{
    /**
     * Add HTTP security headers to responses.
     * SECURITY: Basic protection without CSP (CSP can block dev tools like Vite).
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // SECURITY: Core headers (always safe)
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-Frame-Options', 'DENY');
        $response->headers->set('X-XSS-Protection', '1; mode=block');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');

        // SECURITY: Only enable strict headers in production
        if (config('app.env') === 'production') {
            // Strict HTTPS enforcement (production only)
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
            
            // Content Security Policy for production (no dev server to worry about)
            $csp = implode('; ', [
                "default-src 'self'",
                "script-src 'self' https://cdn.jsdelivr.net https://unpkg.com",
                "style-src 'self' https://cdn.jsdelivr.net https://unpkg.com",
                "img-src 'self' data: https:",
                "font-src 'self' data: https://cdn.jsdelivr.net",
                "connect-src 'self'",
                "frame-ancestors 'none'",
                "base-uri 'self'",
                "form-action 'self'",
            ]);
            
            $response->headers->set('Content-Security-Policy', $csp);
        }

        return $response;
    }
}
