<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\AdminAuth;
use App\Http\Middleware\TrackPageView;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Trust all proxies (required for correct IP detection on Hostinger, Rumahweb, etc.)
        $middleware->trustProxies(at: '*');

        // Exempt MCP JSON-RPC & OAuth endpoints from CSRF
        $middleware->validateCsrfTokens(except: [
            'mcp',
            'mcp/*',
            'oauth/register',
            'oauth/token',
        ]);

        // Register custom middleware aliases
        $middleware->alias([
            'admin.auth'      => AdminAuth::class,
            'track.pageview'  => TrackPageView::class,
        ]);
        
        $middleware->web(append: [
            \App\Http\Middleware\AntiScrapingMiddleware::class,
            \App\Http\Middleware\CaptureUtmMiddleware::class,
            \App\Http\Middleware\OptimizeResponseMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
