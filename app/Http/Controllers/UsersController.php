<?php

namespace App\Http\Controllers;

//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use App\Models\User;
use App\Models\IconIndexPage;
use App\Models\Role;
use App\Models\Team;
use App\Models\Permission;
use DB;
use Auth;

class UsersController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        if (auth()->user()->role_id == 1) {
            $users = User::get();
        }else{
            $users = User::team()->orderBy('id', 'asc')->get();
        }        
        $icons = IconIndexPage::whereIn('iconcode', ['bi bi-binoculars','bi bi-pencil-square','bi bi-trash3-fill',])->pluck('iconcode', 'iconcode');
        $iconview   = $icons['bi bi-binoculars'];
        $iconedit   = $icons['bi bi-pencil-square'];
        $icondelete = $icons['bi bi-trash3-fill'];

        return view('user.index', compact('users', 'iconview', 'iconedit', 'icondelete'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $roles = Role::orderBy('id', 'desc')->get();
        $teams = Team::orderBy('id', 'desc')->get();

        return view('user.create', compact('roles', 'teams'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        Request::validate([
            'name' => ['required', 'string', 'max:45'],
            'username' => ['required', 'string', 'max:10', 'unique:'.User::class],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:45', 'unique:'.User::class],
            'password' => ['required', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name' => Request::get('name'),
            'username' => Request::get('username'),
            'role_id' => Request::get('role_id'),
            'team_id' => Request::get('team_id'),            
            'email' => Request::get('email'),
            'password' => Hash::make(Request::get('password')),
            'status' => Request::get('status'),
            'created_by' => Auth::user()->id,
        ]);

        return redirect()->route('user.index')->with('success', 'The record was saved!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $userAuth = auth()->id();

        if ($userAuth == '1') {
            $user = User::findOrFail($id);
            $roles = Role::orderBy('id', 'desc')->get();
            $teams = Team::orderBy('id', 'desc')->get();
        }else{
            $user = User::team()->findOrFail($id);
            $roles = Role::role()->orderBy('id', 'desc')->get();
            $teams = Team::team()->orderBy('id', 'desc')->get();
        }        

        if ($user->role_id == '1') {
            return redirect()->back()->with('error', __('View SuperAdmin account is not allowed! Use their Profile Menu instead!'));
        }else{
            return view('user.show', compact('user', 'roles', 'teams'));
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $userAuth = auth()->id();

        if ($userAuth == '1') {
            $user = User::findOrFail($id);
            $roles = Role::orderBy('id', 'desc')->get();
            $teams = Team::orderBy('id', 'desc')->get();
        }else{
            $user = User::team()->findOrFail($id);
            $roles = Role::role()->orderBy('id', 'desc')->get();
            $teams = Team::team()->orderBy('id', 'desc')->get();
        }        

        if ($user->role_id == '1' OR $user->id == '2' OR $user->username == 'system') {
            return redirect()->back()->with('error', __('Change SuperAdmin or System account is not allowed! Use their Profile Menu instead!'));
        }else{
            return view('user.edit', compact('user', 'roles', 'teams'));
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $passwordcheck = Request::get('password');

        if ($passwordcheck) {
            $user = User::where('id', $id)->update([
                'name' => Request::get('name'),
                'username' => Request::get('username'),
                'role_id' => Request::get('role_id'),
                'team_id' => Request::get('team_id'),                
                'email' => Request::get('email'),
                'password' => Hash::make(Request::get('password')),
                'status' => Request::get('status'),
                'updated_by' => Auth::user()->id,
            ]);
        }else{
            $user = User::where('id', $id)->update([
                'name' => Request::get('name'),
                'username' => Request::get('username'),
                'role_id' => Request::get('role_id'),
                'team_id' => Request::get('team_id'),                
                'email' => Request::get('email'),
                // 'password' => Hash::make(Request::get('password')),
                'status' => Request::get('status'),
                'updated_by' => Auth::user()->id,
            ]);
        }

        return redirect()->route('user.index')->with('success', 'The record was saved!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $user = User::findOrFail($id);

        if (($user->username == 'superadmin' AND $user->role_id == '1') OR ($user->username == 'system' AND $user->role_id == '3')) {
            return redirect()->back()->with('error', __('Delete the default SuperAdmin or System account is not allowed!'));

        }else{
            if (Auth::user()->role_id == '1') {
                Permission::where('user_id', $id)->delete();
                $user->delete();

                return redirect()->route('user.index')->with('success', __('Deleted Successfully'));

            }else{
            
                return redirect()->back()->with('error', __('Delete record is not allowed if you are not SuperAdmin!'));

            }
            
        }        
    }
}
