<?php

useApp\Http\Middleware\HandleAppearance;
useApp\Http\Middleware\HandleInertiaRequests;
useIlluminate\Foundation\Application;
useIlluminate\Configuration\Exceptions;
useIlluminate\Foundation\Configuration\Middleware;
useIlluminate\Http\Middleware\AddLinkHeadersForPreloadedAssets;
useIlluminate\Http\Request;

returnApplication::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->encryptCookies(except: ['appearance', 'sidebar_state']);

        $middleware->web(append: [
            HandleAppearance::class,
            HandleInertiaRequests::class,
            AddLinkHeadersForPreloadedAssets::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
