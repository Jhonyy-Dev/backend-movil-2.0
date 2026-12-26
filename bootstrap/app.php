<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\HttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Si la página estuvo abierta mucho tiempo, vuelve al formulario en vez de mostrar "419 Page Expired".
        $exceptions->render(function (HttpException $e, Request $request) {
            if ($e->getStatusCode() === 419 && $request->is('eliminar-cuenta')) {
                return redirect()->route('eliminar-cuenta')
                    ->withInput($request->only('email'))
                    ->withErrors(['password' => 'La página estuvo abierta mucho tiempo. Vuelve a escribir tu contraseña.']);
            }
        });
    })->create();
