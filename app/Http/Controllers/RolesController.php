<?php

namespace App\Http\Controllers;

//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use App\Models\Role;
use App\Models\IconIndexPage;
use DB;
use Auth;

class RolesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $roles = Role::orderBy('id', 'asc')->get();
        $icons = IconIndexPage::whereIn('iconcode', ['bi bi-binoculars','bi bi-pencil-square','bi bi-trash3-fill',])->pluck('iconcode', 'iconcode');
        $iconview   = $icons['bi bi-binoculars'];
        $iconedit   = $icons['bi bi-pencil-square'];
        $icondelete = $icons['bi bi-trash3-fill'];

        return view('role.index', compact('roles', 'iconview', 'iconedit', 'icondelete'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //

        return view('role.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        Role::create(Request::all());

        return redirect()->route('role.index')->with('success', 'The record was saved!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $roles = Role::findOrFail($id);

        return view('role.show', compact('roles'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $roles = Role::findOrFail($id);

        return view('role.edit', compact('roles'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $roles = Role::findOrFail($id);
        $roles->update(Request::all());

        return redirect()->route('role.index')->with('success', 'The record was updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //

        $roles = Role::findOrFail($id);

        if ($roles->rolename == 'SuperAdmin' OR $roles->rolename == 'Admin' OR $roles->rolename == 'User') {
            return redirect()->back()->with('error', __('Delete the SuperAdmin, Admin or User role is not allowed!'));
        }else{
            if (Auth::user()->role_id == '1') {
                $roles->delete();

                return redirect()->route('role.index')->with('success', __('Deleted Successfully'));

            }else{
            
                return redirect()->back()->with('error', __('Delete record is not allowed if you are not SuperAdmin!'));

            }
        }
        
    }
}
