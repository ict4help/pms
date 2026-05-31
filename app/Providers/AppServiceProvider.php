<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use App\Models\General;
use App\Models\Application;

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
        // This copy the cert files to storage/certs folder in case are missing on app load
        // \Modules\EFactura\Providers\EFacturaServiceProvider::ensureCertificates();

        // Shares $isInstalled and $settings with Blade views (so your templates know whether to show installer UI, app UI, etc.).
        $isInstalled = File::exists(storage_path('installed.lock'));
        // $settings = null;

        if (!file_exists(storage_path('installed.lock'))) {
            config(['session.driver' => 'file']); //By default the session is saved on DB, but since the DB has no sessions table created yes, we push the session to be save on file only on install process, then will switch back to DB by itself.
        }

        if ($isInstalled && Schema::hasTable('generals')) {
            $settings = General::orderBy('id', 'desc')->first();
            $appStatus = General::first()->appstatus ?? 'Disabled';
            $logoPath = Storage::disk('storageuploadpath')->path('logo/logo.png');
            $appName = $settings->appname ?? 'PMS';
            $recaptchaStatus = $settings->recaptchastatus;
            $showregPage = $settings->showregpage;
            // $sidebarApps = Application::where('status', 'Enabled')->where('appparent_id', 'N/A')->orderBy('appposition', 'asc')->get();
        }else{
            $isInstalled = null;
            $settings = null;
            $appStatus = 'Disabled'; // fallback value if migrating
            $logoPath = Storage::disk('storageuploadpath')->path('logo/logo.png');
            $appName = 'PMS';
            $recaptchaStatus = 'Disabled';
            $showregPage = 'NO';
            // $sidebarApps = collect();
        }
        // dd($isInstalled);

        View::share('isInstalled', $isInstalled);
        View::share('settings', $settings);
        View::share('appMaintenanceStatus', $appStatus);
        View::share('logoPath', $logoPath);
        View::share('appName', $appName);
        View::share('recaptchaStatus', $recaptchaStatus);
        View::share('showregPage', $showregPage);
        // View::share('sidebarApps', $sidebarApps);

        // Create Blade directives for User App Permission
        Blade::if('admin', function ($model) {
        return auth()->check() && auth()->user()->isAdmin($model);
        });
        Blade::if('user', function ($model) {
            return auth()->check() && auth()->user()->isUser($model);
        });

        // Auto-share a title based on route/model name
        View::composer('*', function ($view) {
            // Default to controller name if no explicit title set
            $route = request()->route();
            
            if ($route) {
                // Example: "CountryController@index" → "Country"
                $controller = class_basename(optional($route->getController()));
                $title = Str::before($controller, 'Controller');

                $view->with('title', $title);
            }

            $user = Auth::user();

            if ($user && $user->role_id == 1) {
                $sidebarApps = Application::where('status', 'Enabled')
                    ->where('appparent_id', 'N/A')
                    ->orderBy('appposition', 'asc')
                    ->get();
            } else {
                $sidebarApps = Application::where('status', 'Enabled')
                    ->where('appparent_id', 'N/A')
                    ->whereHas('permissions', function ($query) use ($user) {
                        $query->where('app_write', 1)
                              ->where('user_id', $user?->id);
                    })
                    ->orderBy('appposition', 'asc')
                    ->get();
            }

            $view->with('sidebarApps', $sidebarApps);
        });


        // Maintenance Mode
        /*if (Schema::hasTable('generals')) {
            $appStatus = General::first()->appstatus ?? 'Disabled';
        } else {
            $appStatus = 'Disabled'; // fallback value if migrating
        }

        View::share('appMaintenanceStatus', $appStatus);*/
    }
}
