<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use App\Models\General;
use Symfony\Component\HttpFoundation\Response;

class MaintenanceMode
{
    public function handle(Request $request, Closure $next): Response
    {
        // Default to Disabled if table doesn't exist yet
        $appStatus = 'Disabled';
        if (Schema::hasTable('generals')) {
            $appStatus = General::first()->appstatus ?? 'Disabled';
        }

        $exceptRoutes = ['login', 'logout', 'password/*', 'install*'];

        // Skip maintenance for these routes
        foreach ($exceptRoutes as $route) {
            if ($request->is($route)) {
                return $next($request);
            }
        }

        if ($appStatus === 'Enabled') {

            // If user is logged in and NOT admin
            if (Auth::check() && Auth::user()->role_id != '1') {
                Auth::logout(); // log out immediately
                $request->session()->invalidate(); // clear session
                $request->session()->regenerateToken();
                return response()->view('maintenance'); 
            }

            // If not logged in, just show maintenance page
            if (!Auth::check()) {
                return response()->view('maintenance'); 
            }
        }

        return $next($request);
    }
}
