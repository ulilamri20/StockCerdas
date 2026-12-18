<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Symfony\Component\HttpFoundation\Response;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->trustProxies(at: '*');
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->respond(function (Response $response) {
            if ($response->getStatusCode() === 419) {
                return back()
                    ->withInput(request()->except('password', '_token'))
                    ->with('error', 'Sesi halaman habis. Silakan muat ulang dan coba lagi.')
                    ->withErrors([
                        'email' => 'Sesi halaman habis atau tombol tertekan dua kali. Silakan coba masuk lagi.',
                    ]);
            }

            return $response;
        });
    })->create();