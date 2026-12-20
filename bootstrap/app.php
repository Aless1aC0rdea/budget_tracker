<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Spec 3.10: limba interfetei se alege la fiecare cerere (dupa pornirea sesiunii).
        $middleware->web(append: [\App\Http\Middleware\SetLocale::class]);
        // Cookie-ul de limba ramane necriptat, ca sa poata fi citit simplu.
        $middleware->encryptCookies(except: ['locale']);
        // Spec 3.1: utilizatorul neautentificat este redirectionat la pagina Autentificare.
        $middleware->redirectGuestsTo(fn () => route('login'));
        // Un utilizator deja autentificat care deschide Autentificare/Inregistrare ajunge pe Panou.
        $middleware->redirectUsersTo(fn () => route('dashboard'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
