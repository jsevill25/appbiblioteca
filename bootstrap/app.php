<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\Admin;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Register 'admin' as a route middleware alias instead of appending it
        // to the global stack which would run on every request and cause
        // redirect loops when middleware redirects to '/home'.
        // The Middleware::alias() method expects an array of aliases.
        if (method_exists($middleware, 'alias')) {
            $middleware->alias(['admin' => Admin::class]);
        }
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
