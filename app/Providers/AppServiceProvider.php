<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Schema;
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
        $isInstalled = File::exists(storage_path('installed.lock'));
        $settings = null;

        if ($isInstalled && Schema::hasTable('generals')) {
            $settings = General::orderBy('id', 'desc')->first();
        }

        View::share('isInstalled', $isInstalled);
        View::share('settings', $settings);
        }
}
