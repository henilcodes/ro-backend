<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        apiPrefix: 'api',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web(append: [
            \App\Http\Middleware\BlockLocalhostInProduction::class,
            'throttle:web',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Always answer API routes with JSON (validation errors, 404s, throttling).
        $exceptions->shouldRenderJsonWhen(
            fn (\Illuminate\Http\Request $request) => $request->is('api/*') || $request->expectsJson()
        );

        // Clean 404s for the API instead of leaking model class names.
        $exceptions->render(function (\Symfony\Component\HttpKernel\Exception\NotFoundHttpException $e, \Illuminate\Http\Request $request) {
            if ($request->is('api/*')) {
                return response()->json(['message' => $e->getPrevious() instanceof \Illuminate\Database\Eloquent\ModelNotFoundException ? 'Not found.' : ($e->getMessage() ?: 'Not found.')], 404);
            }
        });
    })->create();
