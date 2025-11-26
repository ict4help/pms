<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        $showregpage = include resource_path('views/auth/variable.php');

        if ($showregpage == 'YES') {
            return view('auth.register');
        }
        else{
            return view('auth.register_prohibited');
        }
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:45'],
            'username' => ['required', 'string', 'max:10'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:45', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'g-recaptcha-response' => ['required', 'string'],
        ]);

        $user = User::create([
            'role_id' => '3',
            'team_id' => '0',
            'status' => 'Inactive',
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'created_by' => '1',
        ]);

        event(new Registered($user));

        // Prevent login if the user is not active
        if ($user->status !== 'Active') {
            return redirect()->route('login')->withErrors([
                'email' => 'Your account is inactive. Please contact support.',
            ]);
        }

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}
