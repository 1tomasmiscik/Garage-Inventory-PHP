<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Session\TokenMismatchException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->statefulApi();
        
        $middleware->encryptCookies(except: []);
        $middleware->web(append: [
            \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
            \Illuminate\Session\Middleware\StartSession::class,
            \Illuminate\View\Middleware\ShareErrorsFromSession::class,
            \Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class,
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
            \App\Http\Middleware\SetSecurityHeaders::class, // ACTIVE NOW
        ]);
        
        // SECURITY: Trim strings and convert empty strings to null
        $middleware->append(\Illuminate\Foundation\Http\Middleware\ConvertEmptyStringsToNull::class);
        $middleware->append(\Illuminate\Foundation\Http\Middleware\TrimStrings::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $isJson = fn ($request) => $request->expectsJson() || $request->wantsJson() || $request->header('X-Requested-With') === 'XMLHttpRequest';
        
        $isProduction = config('app.env') === 'production';

        $exceptions->renderable(function (AuthenticationException $e, $request) use ($isJson) {
            if ($isJson($request)) {
                return response()->json(['message' => 'Unauthenticated. Please login.'], 401);
            }
        });

        $exceptions->renderable(function (TokenMismatchException $e, $request) use ($isJson) {
            if ($isJson($request)) {
                return response()->json(['message' => 'Security check failed (CSRF). Please refresh the page and try again.'], 419);
            }
        });

        $exceptions->renderable(function (NotFoundHttpException $e, $request) use ($isJson) {
            if ($isJson($request)) {
                return response()->json(['message' => 'Resource not found.'], 404);
            }
        });

        $exceptions->renderable(function (MethodNotAllowedHttpException $e, $request) use ($isJson) {
            if ($isJson($request)) {
                return response()->json(['message' => 'Method not allowed.'], 405);
            }
        });

        $exceptions->renderable(function (\Throwable $e, $request) use ($isJson, $isProduction) {
            if ($isJson($request)) {
                $message = $isProduction 
                    ? 'Server error. Please try again later.' 
                    : $e->getMessage();
                
                return response()->json(['message' => $message], 500);
            }
        });
    })->create();
