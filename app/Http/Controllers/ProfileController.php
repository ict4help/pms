<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use App\Models\IconIndexPage;
use App\Models\Role;
use App\Models\Team;
use App\Models\User;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    /*public function edit(Request $request): View
    {
        $roles = Role::orderBy('id', 'desc')->get();
        $teams = Team::orderBy('id', 'desc')->get();

        return view('profile.edit', ['user' => $request->user(), 'roles', 'teams' ]);
    }*/

    public function edit(Request $request)
    {
        //        
        $profile = User::findOrFail(Auth::user()->id);
        $roles = Role::orderBy('id', 'desc')->get();
        $teams = Team::orderBy('id', 'desc')->get();

        return view('profile.edit', compact('profile', 'roles', 'teams'));
        
    }

    /**
     * Update the user's profile information.
     */
    /*public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        // dd($request->password);
        $request->user()->fill($request->validated());

        //if ($request->email) { //If email exist
        if ($request->user()->isDirty('email')) { // If email changed
            $request->user()->email_verified_at = Now();
        }

        if ($request->user()->isDirty('password')) { // If password changed
            $request->user()->password = $request->password;
        }

        $request->user()->save();

        return redirect()->back()->with('success', 'Profile Updated!');
    }*/

    public function update(Request $request)
    {
        //
        $passwordcheck = $request->input('password');

        if ($passwordcheck) {
            $user = User::where('id', Auth::user()->id)->update([
                'name' => $request->input('name'),
                'username' => $request->input('username'),
                // 'role_id' => $request->input('role_id'),
                // 'team_id' => $request->input('team_id'),               
                'email' => $request->input('email'),
                'password' => Hash::make($request->input('password')),
                // 'status' => $request->input('status'),
                'updated_by' => Auth::user()->id,
            ]);
        }else{
            $user = User::where('id', Auth::user()->id)->update([
                'name' => $request->input('name'),
                'username' => $request->input('username'),
                // 'role_id' => $request->input('role_id'),
                // 'team_id' => $request->input('team_id'),                
                'email' => $request->input('email'),
                // 'password' => Hash::make($request->input('password')),
                // 'status' => $request->input('status'),
                'updated_by' => Auth::user()->id,
            ]);
        }

        return redirect()->back()->with('success', 'The Profile was updated!');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
