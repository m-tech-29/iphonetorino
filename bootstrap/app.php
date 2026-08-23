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
        // L'endpoint ops è autenticato via header X-Ops-Token, non da sessione:
        // escluso dalla verifica CSRF.
        $middleware->validateCsrfTokens(except: [
            'ops/vetrino-reseed',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
