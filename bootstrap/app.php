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
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
     'onlyRegisteredPerson'=>\App\Http\Middleware\onlyRegisteredPerson::class,
'onlyDoctors'=>\App\Http\Middleware\onlyDoctors::class,
'onlyAdmin'=>\App\Http\Middleware\onlyAdmin::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
