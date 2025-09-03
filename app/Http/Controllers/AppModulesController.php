<?php

namespace App\Http\Controllers;

//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Str;
use Nwidart\Modules\Facades\Module;
use App\Models\AppModule;
use App\Models\Application;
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
        $iconview = DB::table('icons')->where('iconcode', 'bi bi-binoculars')->value('iconcode');
        $iconedit = DB::table('icons')->where('iconcode', 'bi bi-pencil-square')->value('iconcode');
        $icondelete = DB::table('icons')->where('iconcode', 'bi bi-trash3-fill')->value('iconcode');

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
    /*public function destroy(string $id)
    {
        //
        $appmodule = AppModule::findOrFail($id);
        $moduleName = $appmodule->modulename;

        if (Auth::user()->role_id != '1') {
            return redirect()->back()->with('error', __('Delete record is not allowed if you are not SuperAdmin!'));
        }

        // Check if module exists
        if (Module::has($moduleName)) {
            $modulePath = module_path($moduleName);

            //dd($modulePath);

            if (File::exists($modulePath)) {
                File::deleteDirectory($modulePath);
            }
        } else {
            // Handle gracefully if module doesn't exist
            // dd("Module '{$moduleName}' not found.");
        }

        $appmodule->delete();
        
        // Delete DB row
        Application::where('name', $appmodule->appname)->first()?->delete();                       

        return redirect()->back()->with('success', __('Deleted Successfully'));
    }*/

    public function destroy(string $id)
    {
        $appmodule = AppModule::findOrFail($id);
        $moduleName = $appmodule->modulename;

        if (Auth::user()->role_id != 1) {
            return redirect()->back()->with('error', __('Delete record is not allowed if you are not SuperAdmin!'));
        }

        // Check if module exists in system
        if (\Module::has($moduleName)) {
            $modulePath = module_path($moduleName);

            if (\File::exists($modulePath)) {
                \File::deleteDirectory($modulePath);
            }
        }

        // Remove DB rows
        $appmodule->delete();
        Application::where('name', $appmodule->appname)->first()?->delete();

        // Clear Laravel caches
        \Artisan::call('config:clear');
        \Artisan::call('cache:clear');
        \Artisan::call('view:clear');
        \Artisan::call('route:clear');
        \Artisan::call('optimize:clear');

        // Remove stale module service provider cache
        $cacheFile = base_path('bootstrap/cache/module.php');
        if (file_exists($cacheFile)) {
            unlink($cacheFile);
        }

        // Refresh Composer autoload (preferred way to clean classmap)
        // Fallback: just delete module.php if composer is unavailable
        try {
            exec('composer dump-autoload -o');
        } catch (\Exception $e) {
            // Safe fallback, Laravel will rebuild when needed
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

        // Force module.php to regenerate
        $cacheFile = base_path('bootstrap/cache/module.php');
        if (file_exists($cacheFile)) {
            unlink($cacheFile);
        }

        AppModule::insert( array('appname'=>$modulename, 'modulename'=>$modulename, 'status'=>'Enabled', 'created_by'=>Auth::user()->id, 'updated_by'=>Auth::user()->id) );
        Application::insert( array('name'=>$modulename, 'status'=>'Enabled', 'haschild'=>'YES', 'appparent_id'=>'N/A', 'approute' => NULL, 'apptable'=>'dev_' . $tablename, 'appicon'=>'bi bi-arrows-move', 'appposition'=>$lastsition, 'task'=>'YES', 'created_by'=>Auth::user()->id, 'updated_by'=>Auth::user()->id) );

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
                ? "❌ Table 'dev_$tableName' already exists."
                : "✅ Table 'dev_$tableName' is available."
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
            ->where('migration', 'like', "%create_dev_{$appmoduletable}_table%")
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
        if (Auth::user()->role_id == 1) {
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

            Application::insert( array('name'=>$modulenameinput, 'status'=>'Enabled', 'haschild'=>'N/A', 'appparent_id'=>$moduleid, 'approute' => $modulenamelowercase . '.index', 'apptable'=>$modulenametable, 'appicon'=>'bi bi-arrows-move', 'appposition'=>$lastsition, 'task'=>'YES', 'created_by'=>Auth::user()->id, 'updated_by'=>Auth::user()->id) );

            return redirect()->back()->with('success','Completed with success!');
        }else{
            return redirect()->back()->with('error','This command is prohibited! Only SuperAdmin is allowed!');
        }
    }

    public function migrateMCV(Request $request, $id)
    {
        if (Auth::user()->role_id == 1) {
            $appmodule = AppModule::findOrFail($id);

            Artisan::call("module:migrate {$appmodule->modulename}");

            return redirect()->back()->with('success','Completed with success!');
        }else{
            return redirect()->back()->with('error','This command is prohibited! Only SuperAdmin is allowed!');
        }
    }
}
