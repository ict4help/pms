<?php

namespace App\Http\Controllers;

//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Str;
use Nwidart\Modules\Facades\Module;
use App\Models\AppModule;
use App\Models\IconIndexPage;
use App\Models\Application;
use App\Models\Permission;
use DB;
use Auth;
use File;

class AppModulesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $appmodules = AppModule::orderBy('id', 'desc')->get();
        $icons = IconIndexPage::whereIn('iconcode', ['bi bi-binoculars','bi bi-pencil-square','bi bi-trash3-fill',])->pluck('iconcode', 'iconcode');
        $iconview   = $icons['bi bi-binoculars'];
        $iconedit   = $icons['bi bi-pencil-square'];
        $icondelete = $icons['bi bi-trash3-fill'];

        return view('appmodule.index', compact('appmodules', 'iconview', 'iconedit', 'icondelete'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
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
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $appmodule = AppModule::findOrFail($id);
        $moduleName = $appmodule->modulename;

        if (Auth::user()->role_id != 1) {
            return redirect()->back()->with('error', __('Delete record is not allowed if you are not SuperAdmin!'));
        }

        // Check if MODULE exists in MODULES folder and delete it
        if (\Module::has($moduleName)) {
            $modulePath = module_path($moduleName);

            if (\File::exists($modulePath)) {
                \File::deleteDirectory($modulePath);
            }
        }

        // REMOVE MODULE table from the DB and the record from Permission & Application tables
        $appmodule->delete();
        $appid = Application::where('name', $appmodule->appname)->value('id');
        Permission::where('app_id', $appid)->first()?->delete();
        Application::where('name', $appmodule->appname)->first()?->delete();        

        // REMOVE MODULE FROM modules_statuses.json
        $statusPath = base_path('modules_statuses.json');

        if (file_exists($statusPath)) {
            $json = file_get_contents($statusPath);
            $data = json_decode($json, true);

            if (isset($data[$moduleName])) {
                unset($data[$moduleName]);
                file_put_contents($statusPath, json_encode($data, JSON_PRETTY_PRINT));
            }
        }

        // Clear Laravel caches
        \Artisan::call('config:clear');
        \Artisan::call('cache:clear');
        \Artisan::call('view:clear');
        \Artisan::call('route:clear');
        \Artisan::call('optimize:clear');

        // TRY COMPOSER DUMP (IF AVAILABLE)
        try {
            exec('composer dump-autoload -o');
        } catch (\Throwable $e) {
            // Ignore errors (common on shared hosting)
        }

        return redirect()->back()->with('success', __('Deleted Successfully'));
    }

    public function createNewModule(Request $request)
    {
        if (Auth::user()->role_id != 1) {
            return redirect()->back()->with('error','This command is prohibited! Only SuperAdmin is allowed!');
        }

        $modulename = Request::get('modulename');
        $tablename = Str::plural(strtolower($modulename));
        $moduleroute = strtolower($modulename);
        $moduleversion = '2.0.1';
        //dd($tablename);
        $lastsition1 = Application::max('appposition');
        $lastsition = ++$lastsition1;
        // dd($lastsition);

        Artisan::call("module:make '$modulename'"); // create module
        Artisan::call("module:make-model '$modulename' '$modulename'"); // create Blog model in Blog module
        Artisan::call("make:migration create_'mod_$tablename'_table --path=Modules/'$modulename'/Database/Migrations");
        
        // Clear Laravel caches
        Artisan::call('config:clear');
        Artisan::call('cache:clear');
        Artisan::call('view:clear');
        Artisan::call('route:clear');
        Artisan::call('optimize:clear');
        exec('composer dump-autoload -o');

        AppModule::insert( array('appname'=>$modulename, 'modulename'=>$modulename, 'moduleversion'=>$moduleversion, 'status'=>'Enabled', 'created_by'=>Auth::user()->id, 'updated_by'=>Auth::user()->id) );
        Application::insert( array('name'=>$modulename, 'modelname'=>$modulename, 'status'=>'Enabled', 'haschild'=>'YES', 'appparent_id'=>'N/A', 'approute' => $moduleroute .'.index', 'apptable'=>'mod_' . $tablename, 'appicon'=>'bi bi-arrows-move', 'appposition'=>$lastsition, 'task'=>'YES', 'created_by'=>Auth::user()->id, 'updated_by'=>Auth::user()->id, 'created_at'=>Now(), 'updated_at'=>Now()) );

        return redirect()->back()->with('success','Completed with success!');
    }

    public function checkModuleName(Request $request)
    {
        $modulename = strtolower(Request::input('modulename')); // normalize lowercase
        // pluralize safely (e.g. "category" → "categories")
        $tableName = Str::plural($modulename);
        $exists = Schema::hasTable('dev' .'_' .$tableName);

        return response()->json([
            'exists' => $exists,
            'message' => $exists
                ? "❌ Table 'mod_$tableName' already exists."
                : "✅ Table 'mod_$tableName' is available."
        ]);
    }

    public function migrateNewModule(Request $request, $id)
    {
        if (Auth::user()->role_id != 1) {
            return redirect()->back()->with('error','This command is prohibited! Only SuperAdmin is allowed!');
        }

        $appmodule = AppModule::findOrFail($id);
        $appmoduletable = Application::where('name', $appmodule->modulename)->value('apptable');

        // 1. Check if table exists physically
        $tableExists = Schema::hasTable($appmoduletable);

        // 2. Check if migration is recorded in migrations table
        $migrationExists = DB::table('migrations')
            ->where('migration', 'like', "%create_mod_{$appmoduletable}_table%")
            ->exists();
        // dd($migrationExists);

        if (!$tableExists && !$migrationExists) {
            Artisan::call("migrate --path=Modules/{$appmodule->modulename}/Database/Migrations");
            return redirect()->back()->with('success','Completed with success!');
        } else {
            return redirect()->back()->with('error',"The module is already migrated or partially exists! Please check if table <{$appmoduletable}> exist or the <migrations> table has any record contain <create_{$appmoduletable}_table>");
        }
    }

    public function createModuleMCV(Request $request, $id)
    {
        if (Auth::user()->role_id != 1) {
            return redirect()->back()->with('error','This command is prohibited! Only SuperAdmin is allowed!');
        }

            $appmodule = AppModule::findOrFail($id);
            $appmoduletable = Application::where('name', $appmodule->modulename)->value('apptable');
            $modulenameinput = Request::get('createmodulemcv');
            $modulenamelowercase = strtolower($modulenameinput); // normalize lowercase
            $modulenametable = Str::plural($modulenamelowercase);
            $moduleid = Application::where('name', $appmodule->appname)->value('id');

            $lastsition1 = Application::max('appposition');
            $lastsition = ++$lastsition1;

            // dd($moduleid);

            Artisan::call("module:make-controller '$modulenameinput' '$appmodule->modulename'");
            Artisan::call("module:make-model '$modulenameinput' '$appmodule->modulename'"); // create Post model in Blog module
            Artisan::call("module:make-view {$modulenamelowercase}/index {$appmodule->modulename}");
            Artisan::call("module:make-view {$modulenamelowercase}/create {$appmodule->modulename}");
            Artisan::call("module:make-view {$modulenamelowercase}/edit {$appmodule->modulename}");
            Artisan::call("module:make-view {$modulenamelowercase}/show {$appmodule->modulename}");
            Artisan::call("make:migration create_'$modulenametable'_table --path=Modules/'$appmodule->modulename'/Database/Migrations");

            Application::insert( array('name'=>$modulenameinput, 'modelname'=>$modulenameinput, 'status'=>'Enabled', 'haschild'=>'N/A', 'appparent_id'=>$moduleid, 'approute' => $modulenamelowercase . '.index', 'apptable'=>'mod_' . $modulenametable, 'appicon'=>'bi bi-arrows-move', 'appposition'=>$lastsition, 'task'=>'YES', 'created_by'=>Auth::user()->id, 'updated_by'=>Auth::user()->id) );

            return redirect()->back()->with('success','Completed with success!');
    }

    public function migrateMCV(Request $request, $id)
    {
        if (Auth::user()->role_id != 1) {
            return redirect()->back()->with('error','This command is prohibited! Only SuperAdmin is allowed!');
        }

        $appmodule = AppModule::findOrFail($id);

        Artisan::call("module:migrate {$appmodule->modulename}");

        return redirect()->back()->with('success','Completed with success!');
    }

    public function changeStatus(Request $request, $id)
    {
        if (Auth::user()->role_id != 1) {
            return redirect()->back()->with('error','This command is prohibited! Only SuperAdmin is allowed!');
        }

        $appmodule = AppModule::findOrFail($id);
        $status = Request::get('status');

        if ($status == 'Enabled') {
            AppModule::where('id', $id)->update(['status' => 'Disabled']);
            Application::where('name', $appmodule->appname)->update(['status' => 'Disabled']);
        }else{
            AppModule::where('id', $id)->update(['status' => 'Enabled']);
            Application::where('name', $appmodule->appname)->update(['status' => 'Enabled']);
        }

        return redirect()->back()->with('success','Completed with success!');
    }
}
