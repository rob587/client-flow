<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
    )
  ->withMiddleware(function (Middleware $middleware) {
    $middleware->validateCsrfTokens(except: ['*']);

    $middleware->alias([
        'role' => \App\Http\Middleware\CheckRole::class,
    ]);

    $middleware->append(\Illuminate\Http\Middleware\HandleCors::class);

    $middleware->prependToGroup('api', \App\Http\Middleware\ForceJsonResponse::class);
})
   ->withExceptions(function (Exceptions $exceptions) {
    $exceptions->render(function (\Illuminate\Auth\AuthenticationException $e, $request) {
        if ($request->is('api/*')) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }
    });
})->create();