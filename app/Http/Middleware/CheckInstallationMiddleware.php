<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Schema;
use App\Models\General;
use Symfony\Component\HttpFoundation\Response;

class CheckInstallationMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        /*With Middleware is not working since ask for isInsttalled variable in app.blade.php. So, we use AppServiceProvider to share data/variable with Views Blade*/
        /*If $isInstalled and $settings are needed across all views/layouts, it’s better to move that logic into AppServiceProvider.
        Middleware should mainly handle request logic (redirects, authentication, etc.), while service providers or view composers are better for sharing data with views.*/

        /*$isInstalled = File::exists(storage_path('installed.lock'));
        $settings = null;

        if ($isInstalled && Schema::hasTable('generals')) {
            $settings = General::orderBy('id', 'desc')->first();
        }

        if (! $isInstalled) {
            // Allow only installer + assets during installation
            if ($request->is('install*', 'getIcon', 'getBackgroundImage', 'uploadIconLogin')) {
                return $next($request);
            }

            // Redirect everything else to installer
            return redirect('/install');
        }

        return $next($request);*/
    }
}
