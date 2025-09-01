<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',

        then: function () {
            Route::middleware('web')
                ->prefix('')
                ->name('')
                ->group(base_path('routes/eventorganizer.php'));

                Route::middleware('web')
                ->prefix('')
                ->name('')
                ->group(base_path('routes/role.php'));

                Route::middleware('web')
                ->prefix('')
                ->name('')
                ->group(base_path('routes/user.php'));

                Route::middleware('web')
                ->prefix('')
                ->name('')
                ->group(base_path('routes/eventorganizerstaff.php'));


                ;
        },






    )->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
            'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,
            'role_or_permission' => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,
        ]);
    })
    ->withMiddleware(function (Middleware $middleware) {
        //
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();


