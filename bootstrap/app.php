<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
->withMiddleware(function (Middleware $middleware): void {
        
        // Perbaikan menggunakan fungsi penutupan standar Laravel 11
        $middleware->redirectTo(
            fn ($request) => route('login')
        );

    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();