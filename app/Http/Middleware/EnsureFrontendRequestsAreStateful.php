<?php

namespace App\Http\Middleware;

use Illuminate\Http\Middleware\TrustProxies as Middleware;
use Illuminate\Http\Request;

class EnsureFrontendRequestsAreStateful extends Middleware
{
    /**
     * Get the URIs that should be stateful.
     */
    public static function fromFrontend(Request $request): bool
    {
        return $request->hasHeader('X-Requested-With') ||
               $request->hasHeader('Referer') && str_starts_with($request->header('Referer'), config('app.url'));
    }
}
