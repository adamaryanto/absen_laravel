<?php

use App\Http\Middleware\EnsureRole;
use App\Http\Middleware\ResolveTenant;
use App\Http\Middleware\RewriteTenantPath;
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
        $middleware->alias([
            'role' => EnsureRole::class,
            'tenant' => ResolveTenant::class,
        ]);
        $middleware->web(append: [ResolveTenant::class]);
        $middleware->append(RewriteTenantPath::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
