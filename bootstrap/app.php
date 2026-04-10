<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // No se excluye ninguna ruta del CSRF; el formulario de logout incluye @csrf.
        $middleware->alias([
            'web.auth'     => \App\Http\Middleware\WebAuthMiddleware::class,
            'check.status' => \App\Http\Middleware\CheckUserStatus::class,
            'role'         => \App\Http\Middleware\RoleMiddleware::class,
            'no.incubado'  => \App\Http\Middleware\NoIncubadoMiddleware::class,
            'no.cache'     => \App\Http\Middleware\NoCacheMiddleware::class,
        ]);

        // Aplicar no-cache a todas las rutas autenticadas
        $middleware->appendToGroup('web', \App\Http\Middleware\NoCacheMiddleware::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
