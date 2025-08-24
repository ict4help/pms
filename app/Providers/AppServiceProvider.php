<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\General;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // We use CheckInstallationMiddleware to check the installation.lock file if exist
        
        // Share settings globally if installed + generals table exists
        /*if (file_exists(storage_path('installed.lock')) && Schema::hasTable('generals')) {
            $settings = General::orderBy('id', 'desc')->first();
            View::share('settings', $settings);
        }

        // Blade directive: check if installed
        Blade::if('installed', function () {
            return file_exists(storage_path('installed.lock'));
        });

        // Blade directive: check if NOT installed
        Blade::if('notinstalled', function () {
            return ! file_exists(storage_path('installed.lock'));
        });*/
    }
}
