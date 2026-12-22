<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

$app = Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // php-fpm is only reachable through nginx, and in production nginx only through
        // Traefik, which discards X-Forwarded-* headers sent by clients.
        $middleware->trustProxies(at: '*');
        $middleware->throttleApi('60,1');
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })
    ->create();

// Local development only: containers in production get real environment variables.
$app->loadEnvironmentFrom('.env.prod');

return $app;
