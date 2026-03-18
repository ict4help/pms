<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use \App\Http\Middleware\InstallLockMiddleware;
use \App\Http\Middleware\MaintenanceMode;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        //
        $middleware->web(append:[
            InstallLockMiddleware::class,
            // MaintenanceMode::class,
            // \App\Http\Middleware\CheckInstallationMiddleware::class, // With Middleware is not working since ask for isInsttalled variable in app.blade.php. So, we use AppServiceProvider to share data/variable with Views Blade
            /*If $isInstalled and $settings are needed across all views/layouts, it’s better to move that logic into AppServiceProvider.
            Middleware should mainly handle request logic (redirects, authentication, etc.), while service providers or view composers are better for sharing data with views.*/
        ]);
        $middleware->alias([
            'install.lock' => InstallLockMiddleware::class, //Controls the flow of requests (redirect users depending on whether the app is installed).
        ]);
    })
    ->withCommands([
        __DIR__.'/../app/Console/Commands',  // 👈 auto-load everything in Commands folder
        // App\Console\Commands\RunArtisanCommands::class,
        // App\Console\Commands\RunUpdateCleanup::class,
        // add other command classes here...
    ])
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
