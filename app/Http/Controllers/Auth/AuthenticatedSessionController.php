<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use App\Models\UserAction;
use App\Models\General;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // Load settings from generals table
        $general = General::first(); // or ->where('id',1)->first()

        // Base validation rules
        $rules = [
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ];

        // Add reCAPTCHA rule only if enabled in settings
        if ($general && $general->recaptchastatus == 'Enabled') {
            $rules['g-recaptcha-response'] = ['required', 'string'];
        }

        // Validate
        $request->validate($rules);

        // Authenticate
        $request->authenticate();

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard.index', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        // Log the 'logged out' action when the user logs out
        UserAction::create([
            'user_id'    => Auth::user()->id,
            'user_name'  => Auth::user()->username, // Adjust according to your model field
            'action'     => 'logged out',
            'app_table'  => 'users', // If your user table is 'users'
            'ip'         => $request->ip(),
            'model_id'   => Auth::user()->id,
            'created_by'      => Auth::user()->id,
        ]);

        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
