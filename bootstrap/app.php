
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

        // Pengguna yang belum login diarahkan ke login admin
        $middleware->redirectGuestsTo('/admin/login');

        // Pengguna yang sudah login sebagai admin diarahkan ke dashboard
        $middleware->redirectUsersTo('/admin/dashboard');

        $middleware->alias([
            'nocache' => \App\Http\Middleware\PreventBackHistory::class,
        ]);

    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
