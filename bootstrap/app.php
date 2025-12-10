<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Laravel\Sanctum\Http\Middleware\CheckAbilities;
use Laravel\Sanctum\Http\Middleware\CheckForAnyAbility;
use Illuminate\Routing\Router;

return Application::configure(basePath: dirname(__DIR__))
    
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        using: function (Router $router) {
        $router->middleware('spa')       // 1. Terapkan grup middleware 'spa'
               ->prefix('web')           // 2. Beri prefix (Contoh: /app)
               ->name('app.')           // 3. (Opsional) Beri nama rute
               ->group(base_path('routes/spa.php')); // 4. Muat file Anda
        }
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //$middleware->api(append: [
        //    \Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful::class,
        //]);
        //$middleware->statefulApi();
        //$middleware->web(append: [
        //    \Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful::class,
        //]);

        $middleware->alias([
            'abilities' => CheckAbilities::class,
            'ability' => CheckForAnyAbility::class,
        ]);
        $middleware->group('spa', [
            \Illuminate\Cookie\Middleware\EncryptCookies::class,
            \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
            \Illuminate\Session\Middleware\StartSession::class,
            \Illuminate\View\Middleware\ShareErrorsFromSession::class,
            \Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class,
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
            
            // DAN kita tambahkan middleware Sanctum yang krusial
            \Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful::class,
        ]);

        $middleware->validateCsrfTokens(except: [
            'web/webhooks/midtrans',
        ]);
        
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
