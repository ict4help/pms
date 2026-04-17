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
        if (auth()->id() == 1) {
            $users = User::orderBy('id', 'asc')->get();
        }else{
            $users = User::with('userTeam')->get();
        }        
        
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
        if (Auth::user()->role_id == 1) {
            $users = User::orderBy('name', 'asc')->get();
        }else{
            $users = User::where('team_id', auth()->user()->team_id)->orderBy('name', 'asc')->get();
        }
        
        $apps = Application::where('status', 'Enabled')->orderBy('name', 'asc')->get();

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
        
        //We use whereIn because appid return array
        $appExist = Permission::where('user_id', $userid)->whereIn('app_id', $appid)->first();
        // dd($appExist);

        if (!$appExist) {
            foreach ($appid as $key => $value) {

                if ($write == 'on') {
                    Permission::create([
                        'user_id' => $userid,
                        'app_id' => $appid[$key],
                        'app_write' => '1',
                        'app_read' => '1',
                        'created_by' => Auth::user()->id,
                    ]);
                }

                if ($write == null) {
                    Permission::create([
                        'user_id' => $userid,
                        'app_id' => $appid[$key],
                        'app_write' => '0',
                        'app_read' => '1',
                        'created_by' => Auth::user()->id,
                    ]);
                }
           }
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
        $permission = Permission::findOrFail($id);
        $users = User::orderBy('name', 'asc')->get();
        /*$apps = Application::where('status', 'Enabled')
            ->where(function ($query) use ($permission) {
                $query->where('id', $permission->app_id) // always include current
                      ->orWhereNotIn('id', Permission::where('user_id', $permission->user_id)
                          ->where('id', '!=', $permission->id)
                          ->pluck('app_id'));
            })
            ->orderBy('name', 'asc')
            ->get();*/
        $apps = Application::where('id', $permission->app_id)->orderBy('name', 'asc')->get();

        return view('permission.edit', compact('permission', 'apps', 'users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $userid = Request::get('user_id');
        $appid = Request::get('app_id'); // single value, not array
        $write = Request::get('app_write');
        $read = Request::get('app_read');

        // dd($write);

        // Update the permission
        if ($write == 'on') {
            $data = [
                'user_id' => $userid,
                'app_id' => $appid,
                'app_write' => '1',
                'app_read' => '1',
                'updated_by' => Auth::user()->id,
            ];
        }

        if ($write == null) {
            $data = [
                'user_id' => $userid,
                'app_id' => $appid,
                'app_write' => '0',
                'app_read' => '1',
                'updated_by' => Auth::user()->id,
            ];
        }

        Permission::where('id', $id)->update($data);

        return redirect()->route('permission.index')->with('success', 'The record was updated!');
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
        // dd($read);

        if ($appids) {
            foreach ($appids as $appid) {
                $data = ['updated_by' => Auth::id()]; // base data

                if ($write !== null || $write === 'on') {
                    $data['app_write'] = 1;
                }

                if ($read !== null || $read === 'on') {
                    $data['app_read'] = 1;
                }

                if (!empty($data)) {
                    Permission::where('user_id', $userid)
                        ->where('app_id', $appid)
                        ->update($data);
                }
            }
        }else{
            Permission::where('user_id', $userid)
                ->where('app_id', $appids)
                ->delete();
        }
        
        return redirect()->route('permission.index')->with('success', 'The record was updated!');

    }

    public function changePermissionWrite(Request $request, $id)
    {
        $request = Permission::findOrFail($id);
        $write = Request::get('app_write');
        // dd($write);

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
        // dd($read);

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

    public function removeUserPermissions(Request $request)
    {
        Request::validate([
            'from_user_id' => 'required|exists:users,id',
        ]);

        $fromUser = Request::get('from_user_id');

        // Get source user permissions
        $sourcePermissions = Permission::where('user_id', $fromUser)->get();

        if ($sourcePermissions->isEmpty()) {
            return back()->with('error', 'The selected source user has no permissions to remove.');
        }

        // Remove all User permissions
        // dd(Permission::where('user_id', $fromUser)->count());
        Permission::where('user_id', $fromUser)->delete();

        return back()->with('success', 'Permissions removed successfully!');
    }
}
