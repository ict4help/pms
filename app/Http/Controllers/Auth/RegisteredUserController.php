<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use App\Models\User;
use App\Models\General;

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
        $general = General::first();

        // Base validation rules
        $rules = [
            'name' => ['required', 'string', 'max:45'],
            'username' => ['required', 'string', 'max:10'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:45', 'unique:' . User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ];

        // Conditional reCAPTCHA
        if ($general && $general->recaptchastatus === 'Enabled') {
            $rules['g-recaptcha-response'] = ['required'];
            // better: ['required', 'captcha']
        }

        $request->validate($rules);

        $user = User::create([
            'role_id' => '3',
            'team_id' => '2',
            'status' => 'Active',
            // 'status' => 'Inactive',
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'created_by' => '2',
        ]);

        event(new Registered($user));

        // Send email to ALL admins
        $adminEmails = User::where('role_id', 1)->pluck('email');
        $helpdesk = "https://helpdesk.allinsidemarket.eu";
        $documentation = "https://allinsidemarket.eu/pms/pms-documentation";
        $url = route('user.edit', $user->id);

        foreach ($adminEmails as $email) {
            Mail::html("
                <h3>PMS - New User Registration</h3>
                <p>
                    A new User 
                    (<a href='{$url}' target='_blank'>{$user->name}</a>) 
                    has been registered at <strong>" . now() . "</strong>.
                </p>
                <p>This is an automated message.</p>
            ", function ($message) use ($email) {
                $message->to($email)
                        ->subject('PMS - New User Registration');
            });
        }

        // Prevent login if not active
        if ($user->status !== 'Active') {
            return redirect()->route('login')->withErrors([
                'email' => "Your account is inactive. Please contact our <a href='{$helpdesk}' target='_blank'>support</a> or wait up to 24 hours to be Activated by an Admin if you just Registered!",
            ]);
        }else{
            return redirect()->route('login')->with([
                'success' => 
                "✅ Your account has been successfully registered and you can now log in.
                <p>✅ Currently, your access is limited to the Dashboard view only.</p>
                <p>✅ Full access will be granted once a Super Admin assigns you to a Team.</p>
                <p>✅ You will be notified once this update is completed.</p>
                <p>✅ Please contact our <a href='{$helpdesk}' target='_blank'>support team</a> and provide your desired Team Name and requested Role (Admin - now is User).</p>
                <p>✅ If you choose Admin Role, the you'll be able to add your Users Team later.<p>
                <p>✅ Please check our <a href='{$documentation}' target='_blank'>Documentation</a> before start using the Application.
                <p>✅ If you experience any login issues, feel free to reach out to support for assistance.</p>"
            ]);
        }

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}
