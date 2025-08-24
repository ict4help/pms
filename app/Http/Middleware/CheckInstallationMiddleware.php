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
        $isInstalled = File::exists(storage_path('installed.lock'));
        $settings = null;

        if ($isInstalled && Schema::hasTable('generals')) {
            $settings = General::orderBy('id', 'desc')->first();
        }

        // Share globally with all Blade views
        View::share([
            'isInstalled' => $isInstalled,
            'settings' => $settings,
        ]);

        if (! $isInstalled) {
            // Allow only installer + assets during installation
            if ($request->is('install*', 'getIcon', 'getBackgroundImage', 'uploadIconLogin')) {
                return $next($request);
            }

            // Redirect everything else to installer
            return redirect('/install');
        }

        return $next($request);
    }
}
