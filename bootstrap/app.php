<?php

use App\Exceptions\ErpException;
use App\Http\Middleware\CheckTcode;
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
        $middleware->alias(['tcode' => CheckTcode::class]);
        $middleware->redirectGuestsTo('/login');
        $middleware->redirectUsersTo('/');
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // Galat bisnis ala SAP: transaksi dibatalkan (rollback) dan pesan tampil di status bar
        $exceptions->render(function (ErpException $e, $request) {
            return back()->withInput()->with('error', $e->getMessage());
        });
    })->create();
