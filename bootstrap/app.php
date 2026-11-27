<?php

use App\Http\Middleware\EnsureManager;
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
        $middleware->alias([
            'manager' => EnsureManager::class,
        ]);

        // Redirect authenticated users visiting guest routes (login/register) appropriately
        $middleware->redirectUsersTo(function (Request $request) {
            $user = $request->user();
            if ($user && $user->isManager()) {
                return route('books.manage');
            }
            return route('books.index');
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
