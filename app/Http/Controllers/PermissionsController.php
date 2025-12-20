<?php

namespace App\Http\Controllers;

//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use App\Models\Permission;
use App\Models\IconIndexPage;
use App\Models\User;
use App\Models\Application;
use DB;
use Auth;

class PermissionsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $permissions = Permission::orderBy('id', 'asc')->get();
        $users = User::orderBy('id', 'asc')->get();
        $icons = IconIndexPage::whereIn('iconcode', ['bi bi-binoculars','bi bi-pencil-square','bi bi-trash3-fill',])->pluck('iconcode', 'iconcode');
        $iconview   = $icons['bi bi-binoculars'];
        $iconedit   = $icons['bi bi-pencil-square'];
        $icondelete = $icons['bi bi-trash3-fill'];

        return view('permission.index', compact('permissions', 'users', 'iconview', 'iconedit', 'icondelete'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $users = User::orderBy('name', 'asc')->get();
        $apps = Application::orderBy('name', 'asc')->get();

        return view('permission.create', compact('apps', 'users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //

        $userid = Request::get('user_id');
        $appid = Request::get('app_id');
        $write = Request::get('app_write');
        $read = Request::get('app_read');
        //dd($read);

        //$write1[] = in_array($appRead, $write) ? 1 : 0;
               
        foreach ($appid as $key => $value) {
            //$write1 = in_array($key, $write) ? 0 : 1;
            //$read1 = in_array($key, $read) ? 0 : 1;
            //dd($write1);

            if ($write != null) {
                Permission::create([
                    'user_id' => $userid,
                    'app_id' => $appid[$key],
                    'app_write' => '1',
                    'app_read' => '1',
                    'created_by' => Auth::user()->id,
                    'updated_by' => Auth::user()->id,
                ]);
            }else{
                Permission::create([
                    'user_id' => $userid,
                    'app_id' => $appid[$key],
                    'app_write' => '0',
                    'app_read' => '1',
                    'created_by' => Auth::user()->id,
                    'updated_by' => Auth::user()->id,
                ]);
            }
            /*Permission::create([
                'app_id' => $appid[$key],
                'app_write' => $write,
                'app_read' => $read,
                'created_by' => Auth::user()->id,
            ]);*/
        }
            return redirect()->route('permission.index')->with('success', 'The record was saved!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $permissions = Permission::findOrFail($id);
        $users = User::orderBy('name', 'asc')->get();
        $apps = Application::orderBy('name', 'asc')->get();

        return view('permission.edit', compact('permissions', 'apps', 'users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function editPermission()
    {
        //
        $users = User::orderBy('name', 'asc')->get();
        $apps = Application::orderBy('name', 'asc')->get();

        return view('permission.edit', compact('apps', 'users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function updatePermission(Request $request)
    {
        //
        $userid = Request::get('user_id');
        $appids = Request::get('app_id');
        $write = Request::get('app_write');
        $read = Request::get('app_read');
        //dd($appids);

        foreach ($appids as $appid) {
            if ($write != null) {
                Permission::where('user_id', $userid)->where('app_id', $appid)->update([
                    'app_write' => '1',
                    'app_read' => '1',
                    'updated_by' => Auth::user()->id,
                ]);
            }else{
                Permission::where('user_id', $userid)->where('app_id', $appid)->update([
                    'app_write' => '0',
                    'app_read' => '1',
                    'updated_by' => Auth::user()->id,
                ]);
            }
        }

        return redirect()->route('permission.index')->with('success', 'The record was updated!');

    }

    public function changePermissionWrite(Request $request, $id)
    {
        $request = Permission::findOrFail($id);
        $write = Request::get('app_write');
        $read = Request::get('app_read');
        //dd($write);

        if ($write != null) {
            Permission::where('id', $id)->update([
                'app_write' => '1',
                'updated_by' => Auth::user()->id,
            ]);
        }else{
            Permission::where('id', $id)->update([
                'app_write' => '0',
                'updated_by' => Auth::user()->id,
            ]);
        }

        $request->save();

        return redirect()->back()->with('success', 'The record was updated!');
    }

    public function changePermissionRead(Request $request, $id)
    {
        $request = Permission::findOrFail($id);
        $read = Request::get('app_read');
        //dd($write);

        if ($read != null) {
            Permission::where('id', $id)->update([
                'app_read' => '1',
                'created_by' => Auth::user()->id,
            ]);
        }else{
            Permission::where('id', $id)->update([
                'app_read' => '0',
                'created_by' => Auth::user()->id,
            ]);
        }

        $request->save();

        return redirect()->back()->with('success', 'The record was updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $permissions = Permission::findOrFail($id);

        if (Auth::user()->role_id == '1') {
            $permissions->delete();

            return redirect()->route('permission.index')->with('success', __('Deleted Successfully'));

        }else{
        
            return redirect()->back()->with('error', __('Delete record is not allowed if you are not SuperAdmin!'));

        }
        
    }

    public function copyPermissions(Request $request)
    {
        Request::validate([
            'from_user_id' => 'required|exists:users,id',
            'to_user_id'   => 'required|exists:users,id|different:from_user_id',
        ]);

        $fromUser = Request::get('from_user_id');
        $toUser   = Request::get('to_user_id');

        // Get source user permissions
        $sourcePermissions = Permission::where('user_id', $fromUser)->get();

        if ($sourcePermissions->isEmpty()) {
            return back()->with('error', 'The selected source user has no permissions to copy.');
        }

        // Delete old permissions before copy
        // Permission::where('user_id', $toUser)->delete();

        foreach ($sourcePermissions as $perm) {

            /*Permission::updateOrCreate(
                [
                    'user_id' => $toUser,
                    'app_id'  => $perm->app_id
                ],
                [
                    'app_write'  = > $perm->app_write,
                    'app_read'   = > $perm->app_read,
                    'created_by' => auth()->id(),
                    'updated_by' => auth()->id(),
                ]
            );*/

            // Only copy if missing (no overwriting)
            if (!Permission::where('user_id', $toUser)->where('app_id', $perm->app_id)->exists()) {
                Permission::create([
                    'user_id'    => $toUser,
                    'app_id'     => $perm->app_id,
                    'app_write'  => $perm->app_write,
                    'app_read'   => $perm->app_read,
                    'created_by' => auth()->id(),
                    'updated_by' => auth()->id(),
                ]);
            }
        }

        return back()->with('success', 'Permissions copied successfully!');
    }
}
