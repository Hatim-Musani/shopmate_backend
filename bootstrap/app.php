<?php

use App\Http\Middleware\CheckApiKeyMiddleware;
use App\Http\Middleware\checkApiPermission;
use App\Http\Middleware\CheckAuth;
use App\Http\Middleware\CheckWebAuth;
use App\Http\Middleware\LogApiRequests;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'checkApiKey' => CheckApiKeyMiddleware::class,
            'checkAuth' => CheckAuth::class,
            'checkWebAuth' => CheckWebAuth::class,
            'checkApiPermission' => checkApiPermission::class,
            'ApiLog' => LogApiRequests::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
