<?php

use App\Http\Middleware\EnsureAccountUsable;
use App\Http\Middleware\EnsureApproved;
use App\Http\Middleware\EnsureRole;
use App\Http\Middleware\SetLocale;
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
        $middleware->alias([
            'role' => EnsureRole::class,
            'approved' => EnsureApproved::class,
        ]);
        $middleware->validateCsrfTokens(except: ['toyyibpay/callback']);
        $middleware->web(append: [SetLocale::class, EnsureAccountUsable::class]);
        $middleware->redirectGuestsTo('/log-masuk');
        $middleware->redirectUsersTo('/utama');
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();