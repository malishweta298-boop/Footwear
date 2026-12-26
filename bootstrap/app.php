<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use App\Http\Middleware\CheckPermission;
use App\Http\Middleware\ResolveTenantDatabase;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'permission' => CheckPermission::class,
            'subscription.modules' => \App\Http\Middleware\CheckSubscriptionModule::class,
            '2fa' => \App\Http\Middleware\EnsureTwoFactorVerified::class,
            'tenant' => ResolveTenantDatabase::class,
        ]);

$middleware->web(append: [
    ResolveTenantDatabase::class,
]);

        $middleware->prependToPriorityList(
    before: \Illuminate\Auth\Middleware\Authenticate::class,
    prepend: ResolveTenantDatabase::class
);

        $middleware->redirectGuestsTo(function (Request $request) {
            if ($request->is('super-admin') || $request->is('super-admin/*')) {
                return route('super-admin.login');
            }

            return route('login');
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })
    ->create();

