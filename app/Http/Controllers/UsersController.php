<?php

namespace App\Http\Controllers;

//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use App\Models\User;
use App\Models\Role;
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
        $users = User::orderBy('id', 'asc')->get();
        $iconview = DB::table('icons')->value('icon_view');
        $iconedit = DB::table('icons')->value('icon_edit');
        $icondelete = DB::table('icons')->value('icon_delete');

        return view('user.index', compact('users', 'iconview', 'iconedit', 'icondelete'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $roles = Role::orderBy('id', 'desc')->get();

        return view('user.create', compact('roles'));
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

        /*$request = new User;

        $request->role_id = Request::get('role_id'); 
        $request->name = Request::get('name'); 
        $request->username = Request::get('username');
        $request->email = Request::get('name'); 
        $request->password = Request::get('username');
        $request->status = Request::get('status');
        $request->created_by = Auth::user()->id;

        $request->save();*/

        $user = User::create([
            'role_id' => Request::get('role_id'),
            'name' => Request::get('name'),
            'username' => Request::get('username'),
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
        $users = User::findOrFail($id);
        $roles = Role::orderBy('id', 'desc')->get();

        return view('user.show', compact('users', 'roles'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $users = User::findOrFail($id);
        $roles = Role::orderBy('id', 'desc')->get();

        return view('user.edit', compact('users', 'roles'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //

        $user = User::where('id', $id)->update([
            'role_id' => Request::get('role_id'),
            'name' => Request::get('name'),
            'username' => Request::get('username'),
            'email' => Request::get('email'),
            'password' => Hash::make(Request::get('password')),
            'status' => Request::get('status'),
            'updated_by' => Auth::user()->id,
        ]);

        // $passwordcheck = Request::get('password');
        //dd($passwordcheck);

        /*if ($passwordcheck) {
                Request::validate([
                'name' => ['required', 'string', 'max:45'],
                'password' => [Rules\Password::defaults()],
            ]);

            $user = User::where('id', $id)->update([
                'role_id' => Request::get('role_id'),
                'name' => Request::get('name'),
                'password' => Hash::make(Request::get('password')),
                'status' => Request::get('status'),
                'updated_by' => Auth::user()->id,
            ]);

        }else{
            Request::validate([
                'name' => ['required', 'string', 'max:45'],
            ]);

            $user = User::where('id', $id)->update([
                'role_id' => Request::get('role_id'),
                'name' => Request::get('name'),
                'status' => Request::get('status'),
                'updated_by' => Auth::user()->id,
            ]);
        } */

        return redirect()->route('user.index')->with('success', 'The record was saved!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $user = User::findOrFail($id);

        if (($user->name == 'SuperAdmin' AND $user->role_id == '1') OR ($user->name == 'Admin' AND $user->role_id == '2') OR ($user->name == 'User' AND $user->role_id == '3')) {
            return redirect()->back()->with('error', __('Delete SuperAdmin, Admin or User account is not allowed!'));

        }else{
            if (Auth::user()->role_id == '1') {
                
                $user->delete();

            }else{
            
                return redirect()->back()->with('error', __('Delete record is not allowed if you are not SuperAdmin!'));

            }
        }

        return redirect()->route('user.index')->with('success', __('Deleted Successfully'));
    }
}
