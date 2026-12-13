<?php

use App\Http\Middleware\ApplyLiteSpeedPurgeHeader;
use App\Http\Middleware\EnsureUserHasRole;
use App\Http\Middleware\EnsureUserIsNotBanned;
use App\Http\Middleware\LiteSpeedCacheHeaders;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->encryptCookies(except: [
            'pusatgta6_auth',
        ]);

        $middleware->web(append: [
            ApplyLiteSpeedPurgeHeader::class,
        ]);

        $middleware->alias([
            'role' => EnsureUserHasRole::class,
            'not-banned' => EnsureUserIsNotBanned::class,
            'lscache' => LiteSpeedCacheHeaders::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request): bool => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
