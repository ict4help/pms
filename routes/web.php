<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\DashboardsController;
use App\Http\Controllers\GeneralsController;
use App\Http\Controllers\PermissionsController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\InstallationsController;
use App\Http\Controllers\ApplicationsController;
use App\Http\Controllers\MCVsController;
use App\Http\Controllers\ContactsController;
use App\Http\Controllers\CountriesController;
use App\Http\Controllers\CurrenciesController;
use App\Http\Controllers\TaxesController;
use App\Http\Controllers\TasksController;
use App\Http\Controllers\CustomersController;
use App\Http\Controllers\SuppliersController;
use App\Http\Controllers\ContractsController;
use App\Http\Controllers\ContractTypesController;
use App\Http\Controllers\ProjectsController;
use App\Http\Controllers\InvoicesController;
use App\Http\Controllers\InvoiceItemsController;
use App\Http\Controllers\ItemsController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\RolesController;
use App\Http\Controllers\TeamsController;
use App\Http\Controllers\ToDosController;
use App\Http\Controllers\EmailLogsController;
use App\Http\Controllers\UserActionsController;
use App\Http\Controllers\AppModulesController;
use App\Http\Controllers\CreditNotesController;
use App\Http\Controllers\CreditNoteItemsController;
use App\Http\Controllers\PaymentsController;
use App\Models\User;
use App\Models\MCV;
use App\Models\Task;
use App\Models\Item;
use App\Models\Application;
use App\Models\General;
use App\Models\CronTask;
use App\Models\EmailLog;
use App\Models\AppModule;
use App\Models\Project;
use App\Models\InvoiceItem;

/*Route::get('/', function () {
    return view('mainpage');
});*/

Route::get('welcome', function () {
    return view('welcome');
})->middleware(['auth', 'verified'])->name('welcome');

Route::get('/documentation', function () { return view('documentation');});
Route::get('/description', function () { return view('description');});

//Route::get('/uploadIconDashboard/', 'App\Http\Controllers\FilesController@getIconDashboard')->name('uploadIconDashboard');
Route::get('/getLogo/{file}', 'App\Http\Controllers\FilesController@getLogo')->name('getLogo');
Route::get('/getBackground/{file}', 'App\Http\Controllers\FilesController@getBackgroundIcon')->name('getBackgroundImage');
Route::get('/getIcon/{file}', 'App\Http\Controllers\FilesController@getIcon')->name('getIcon');

Route::prefix('install')->group(function() {
    Route::get('/', [InstallationsController::class, 'welcome'])->name('install.welcome');
    Route::get('/step', [InstallationsController::class, 'step'])->name('install.step');
    Route::get('/step1', [InstallationsController::class, 'step1'])->name('install.step1');
    Route::post('/saveStep1', [InstallationsController::class, 'saveStep1'])->name('install.saveStep1');
    Route::get('/step2', [InstallationsController::class, 'step2'])->name('install.step2');
    Route::post('/runMigration', [InstallationsController::class, 'runMigration'])->name('install.runMigration');
    Route::get('/done', [InstallationsController::class, 'step3'])->name('install.step3');
});
    
Route::get('mcvexecute', function () {
    if (Auth::user()->role_id == 1) {
        $mcvdbs = MCV::where('status', 'N/A')->orderBy('id', 'desc')->get();
        //dd($mcvdbs);
        foreach ($mcvdbs as $mcvdb) {
            Artisan::call("make:model '$mcvdb->model'");
            Artisan::call("make:controller '$mcvdb->controller' --resource");
            Artisan::call("make:view '$mcvdb->view'/index ");
            Artisan::call("make:view $mcvdb->view/create ");
            Artisan::call("make:view $mcvdb->view/edit ");
            Artisan::call("make:view $mcvdb->view/show ");
            Artisan::call("make:migration '$mcvdb->table' ");
            //Artisan::call('migrate');
            MCV::where('id', $mcvdb->id)->update( array('status'=>'EXE') );
        }
            return redirect()->back()->with('success','Completed with success!');
    }else{
        return redirect()->back()->with('error','This command is prohibited! Only SuperAdmin is allowed!');
    }
})->middleware(['auth', 'verified'])->name('mcvexecute');


Route::get('mcvmigrate', function () {
    if (Auth::user()->role_id == 1) {
        $mcvdbs = MCV::where('status', 'EXE')->orderBy('id', 'desc')->get();
        //dd($mcvdbs);
        foreach ($mcvdbs as $mcvdb) {
            Artisan::call('migrate');
            MCV::where('id', $mcvdb->id)->update( array('status'=>'Done') );
        }
            return redirect()->back()->with('success','Completed with success!');
    }else{
        return redirect()->back()->with('error','This command is prohibited! Only SuperAdmin is allowed!');
    }
})->middleware(['auth', 'verified'])->name('mcvmigrate');

//Artisan Commands Run All
Route::get('artisancommands', function () {
    if (Auth::user()->role_id == '1') {
        Artisan::call('run:artisancommands');
        return redirect()->back()->with('success', __('Completed With Success!'));
    }else{
        return redirect()->back()->with('error', __('This command is prohibited! Only SuperAdmin is allowed!'));
    }
})->middleware(['auth', 'verified'])->name('artisancommands');

//Artisan Commands One By One
Route::resource('command', 'App\Http\Controllers\CommandsController');
Route::post('cacheclear', function () {
    if (Auth::user()->role_id == 1) {
        Artisan::call('cache:clear');
        return redirect()->back()->with('success','Completed with success!');
    }else{
        return redirect()->back()->with('error','This command is prohibited! Only SuperAdmin is allowed!');
    }
})->middleware(['auth', 'verified'])->name('cacheclear');
Route::post('configclear', function () {
    if (Auth::user()->role_id == 1) {
        Artisan::call('config:clear');
        return redirect()->back()->with('success','Completed with success!');
    }else{
        return redirect()->back()->with('error','This command is prohibited! Only SuperAdmin is allowed!');
    }
})->middleware(['auth', 'verified'])->name('configclear');
Route::post('viewclear', function () {
    if (Auth::user()->role_id == 1) {
        Artisan::call('view:clear');
        return redirect()->back()->with('success','Completed with success!');
    }else{
        return redirect()->back()->with('error','This command is prohibited! Only SuperAdmin is allowed!');
    }
})->middleware(['auth', 'verified'])->name('viewclear');
Route::post('composer-dump-autoload', function () {
    if (Auth::user()->role_id == 1) {
        /*system('composer dump-autoload');
        exec('composer dump-autoload');
        passthru('composer dump-autoload');*/
        // shell_exec('php artisan dump-autoload');
        shell_exec('composer dump-autoload');
        Artisan::call('optimize:clear');
        return redirect()->back()->with('success','Completed with success!');
    }else{
        return redirect()->back()->with('error','This command is prohibited! Only SuperAdmin is allowed!');
    }
})->middleware(['auth', 'verified'])->name('composer-dump-autoload');
Route::post('routeclear', function () {
    if (Auth::user()->role_id == 1) {
        Artisan::call('route:clear');
        return redirect()->back()->with('success','Completed with success!');
    }else{
        return redirect()->back()->with('error','This command is prohibited! Only SuperAdmin is allowed!');
    }
})->middleware(['auth', 'verified'])->name('routeclear');
Route::post('keygenerate', function () {
    if (Auth::user()->role_id == 1) {
        Artisan::call('key:generate');
        Auth::guard('web')->logout();
        //return view('auth.login')->with('success','Completed with success!');
        return redirect('/');
        //return redirect()->back()->with('success','Completed with success!');
    }else{
        return redirect()->back()->with('error','This command is prohibited! Only SuperAdmin is allowed!');
    }
})->middleware(['auth', 'verified'])->name('keygenerate');


Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardsController::class, 'index'])->name('dashboard');

    Route::post('/admin/maintenance-toggle', [GeneralsController::class, 'toggleMaintenance'])->name('admin.maintenance.toggle');
    
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    //MCV
    Route::resource('mcv', 'App\Http\Controllers\MCVsController');
    Route::post('mcv_mass_destroy', [MCVsController::class, 'massDestroy'])->name('mcv.mass_destroy');

    //Dashboard & Countdown
    Route::get('/', [DashboardsController::class, 'index'])->name('dashboard');
    Route::resource('dashboard', 'App\Http\Controllers\DashboardsController');
    Route::get('/countdown/', 'App\Http\Controllers\DashboardsController@showCountdown')->name('countdown');
    Route::post('/dashboard/project/update-stage', [DashboardsController::class, 'updateProjectStage'])
    ->name('dashboard.project.update-stage');

    //Users
    Route::resource('user', 'App\Http\Controllers\UsersController');
    Route::post('user_mass_destroy', [UsersController::class, 'massDestroy'])->name('user.mass_destroy');

    //Roles
    Route::resource('role', 'App\Http\Controllers\RolesController');
    Route::post('role_mass_destroy', [RolesController::class, 'massDestroy'])->name('role.mass_destroy');

    //Teams
    Route::resource('team', 'App\Http\Controllers\TeamsController');
    Route::post('team_mass_destroy', [TeamsController::class, 'massDestroy'])->name('team.mass_destroy');

    //Settings
    Route::resource('setting', 'App\Http\Controllers\DashboardsController');

    //Permission
    Route::resource('permission', 'App\Http\Controllers\PermissionsController');
    Route::get('/editPermission', [PermissionsController::class, 'editPermission'])->name('permission.editPermission');
    Route::post('/updatePermission', [PermissionsController::class, 'updatePermission'])->name('permission.updatePermission');
    Route::post('/changePermissionwrite{id}', [PermissionsController::class, 'changePermissionWrite'])->name('permission.changePermissionWrite');
    Route::post('/changePermissionread{id}', [PermissionsController::class, 'changePermissionRead'])->name('permission.changePermissionRead');
    Route::post('/permissions/copy', [PermissionsController::class, 'copyPermissions'])->name('permissions.copy');
    Route::post('/permissions/remove', [PermissionsController::class, 'removeUserPermissions'])->name('permissions.remove');

    //Application
    Route::resource('application', 'App\Http\Controllers\ApplicationsController');
    Route::post('application_mass_destroy', [ApplicationsController::class, 'massDestroy'])->name('application.mass_destroy');
    Route::post('/application-reorder', [ApplicationsController::class, 'reorder'])->name('application.reorder');

    //Company
    Route::resource('company', 'App\Http\Controllers\CompaniesController');

    //Customer
    Route::resource('customer', 'App\Http\Controllers\CustomersController');
    Route::post('customer_mass_destroy', [CustomersController::class, 'massDestroy'])->name('customer.mass_destroy');
    Route::get('/customer/{id}/clone', [CustomersController::class, 'cloneCustomer'])->name('customer.cloneCustomer');

    //Contact
    Route::resource('contact', 'App\Http\Controllers\ContactsController');
    Route::post('contact_mass_destroy', [ContactsController::class, 'massDestroy'])->name('contact.mass_destroy');

    //Country
    Route::resource('country', 'App\Http\Controllers\CountriesController');
    Route::post('country_mass_destroy', [CountriesController::class, 'massDestroy'])->name('country.mass_destroy');

    //Currency
    Route::resource('currency', 'App\Http\Controllers\CurrenciesController');
    Route::post('currency_mass_destroy', [CurrenciesController::class, 'massDestroy'])->name('currency.mass_destroy');

    //Tax
    Route::resource('tax', 'App\Http\Controllers\TaxesController');
    Route::post('tax_mass_destroy', [TaxesController::class, 'massDestroy'])->name('tax.mass_destroy');

    /*Route::prefix('tax')->group(function () {
    Route::get('/', [TaxesController::class, 'index'])->name('tax.index');
    Route::get('/{id}', [TaxesController::class, 'show'])->name('tax.show');
    });*/

    //Task
    Route::resource('task', 'App\Http\Controllers\TasksController');
    Route::post('/changeTaskStatus{id}', [TasksController::class, 'changeTaskStatus'])->name('task.changeTaskStatus');
    Route::get('/taskSelection', [TasksController::class, 'indexSelection'])->name('task.indexSelection');
    Route::post('task_mass_destroy', [TasksController::class, 'massDestroy'])->name('task.mass_destroy');
    Route::get('task-dropdown', function(Request $request){
        $relatedapp = $request::input('related_app');
        $apptable = App\Models\Application::where('id', $relatedapp)->value('apptable');
        //$item1 = App\Models\Application::where('id', $relatedapp)->where('status', 'Enabled')->orderBy('id', 'asc')->get();
        $item1 = DB::table($apptable)->orderBy('id', 'desc')->get(); //We canot use orderBy name because not all app have name as column
        //dd($item1);
        return Response::json($item1);
    });
    Route::get('/task_dashboard/events', [TasksController::class, 'getCalendarEvents'])->name('task.dashboard.events');

    //Contract
    Route::resource('contract', 'App\Http\Controllers\ContractsController');
    Route::get('/contractSelection', [ContractsController::class, 'indexSelection'])->name('contract.indexSelection');
    Route::post('contract_mass_destroy', [ContractsController::class, 'massDestroy'])->name('contract.mass_destroy');

    //ContractType
    Route::resource('contracttype', 'App\Http\Controllers\ContractTypesController');
    Route::post('contracttype_mass_destroy', [ContractTypesController::class, 'massDestroy'])->name('contracttype.mass_destroy');

    //Project
    Route::resource('project', 'App\Http\Controllers\ProjectsController');
    Route::get('/projectSelection', [ProjectsController::class, 'indexSelection'])->name('project.indexSelection');
    Route::post('/changeprojectStatus{id}', [ProjectsController::class, 'changeProjectStatus'])->name('project.changeprojectStatus');
    Route::post('project_mass_destroy', [ProjectsController::class, 'massDestroy'])->name('project.mass_destroy');
    Route::get('/project/{id}/clone', [ProjectsController::class, 'cloneProject'])->name('project.cloneProject');
    Route::get('customer-dropdown', function(Request $request){
        $customerid = $request::input('customer_id');
        $customertable = Project::where('customer_id', $customerid)->active()->orderBy('name', 'asc')->get();
        //$item1 = App\Models\Application::where('id', $relatedapp)->enabled()->orderBy('id', 'asc')->get();
        // $item1 = DB::table($apptable)->get();
        //dd($item1);
        return Response::json($customertable);
    });

    //Invoice
    Route::resource('invoice', 'App\Http\Controllers\InvoicesController');
    Route::get('/invoiceSelection', [InvoicesController::class, 'indexSelection'])->name('invoice.indexSelection');
    Route::post('invoice_mass_destroy', [InvoicesController::class, 'massDestroy'])->name('invoice.mass_destroy');
    Route::get('itemid-dropdown', function(Request $request){
        /*$itemid = $request::input(['item_id']);
        $item1 = App\Models\Item::where('id', $itemid)->active()->orderBy('id', 'asc')->get();
        return Response::json($item1);*/

        $itemid = $request::input('item_id');

        // Fetch the item with its unit relationship
        $item = Item::where('id', $itemid)
                    ->active()
                    ->with('itemUnit') // Use Eloquent relationship
                    ->first(); // Fetch a single item

        if (!$item) {
            return response()->json(['error' => 'Item not found'], 404);
        }

        return response()->json([
            'item_code' => $item->item_code,
            'tax_id' => $item->tax_id,
            'price' => $item->price,
            'unit_id' => $item->unit_id,
            'unitname' => $item->itemUnit ? $item->itemUnit->unitname : '' // Fetch unit name
        ]);
    });
    Route::get('/invoice/{id}/pdf', [InvoicesController::class, 'generatePDF'])->name('invoice.generatePDF');
    Route::get('/invoice/{id}/clone', [InvoicesController::class, 'cloneInvoice'])->name('invoice.cloneInvoice');

    //InvoiceItem
    Route::resource('invoiceitem', 'App\Http\Controllers\InvoiceItemsController');
    Route::post('/destroyItem{id}', [InvoiceItemsController::class, 'destroyItem'])->name('invoiceitem.destroyItem');

    //Item
    Route::resource('item', 'App\Http\Controllers\ItemsController');
    Route::post('newunit', [ItemsController::class, 'itemUnitStore'])->name('itemUnit.store');
    Route::post('newgroup', [ItemsController::class, 'itemGroupStore'])->name('itemGroup.store');
    Route::post('newlocation', [ItemsController::class, 'itemLocationStore'])->name('itemLocation.store');
    Route::get('/item/{id}/clone', [ItemsController::class, 'cloneItem'])->name('item.cloneItem');

    //ItemLocation
    Route::resource('itemlocation', 'App\Http\Controllers\ItemLocationsController');

    //Group
    Route::resource('group', 'App\Http\Controllers\GroupsController');

    //Supplier
    Route::resource('supplier', 'App\Http\Controllers\SuppliersController');
    Route::get('/supplier/{id}/clone', [SuppliersController::class, 'cloneSupplier'])->name('supplier.cloneSupplier');

    //Unit
    Route::resource('unit', 'App\Http\Controllers\UnitsController');

    //ToDo
    Route::resource('todo', 'App\Http\Controllers\ToDosController');
    Route::get('/todoSelection', [ToDosController::class, 'indexSelection'])->name('todo.indexSelection');
    Route::post('/changeToDoStatus{id}', [ToDosController::class, 'changeToDoStatus'])->name('todo.changeToDoStatus');
    Route::get('/todo/{id}/clone', [ToDosController::class, 'cloneToDo'])->name('todo.cloneToDo');

    //General
    Route::resource('general', 'App\Http\Controllers\GeneralsController');
    Route::get('/license-check', [GeneralsController::class, 'licenseCheck'])->name('license.check'); // For some reason license/check is not working
    Route::post('/update/import', [GeneralsController::class, 'importUpdate'])->name('update.import');
    Route::get('/update/logs', [GeneralsController::class, 'showUpdateLogs'])->name('update.logs');
    Route::post('/run-update-cleanup', [GeneralsController::class, 'runCleanup'])->name('update.cleanup');
    Route::get('/update/download', [GeneralsController::class, 'downloadZip'])->name('update.download');
    
    //UserAction
    Route::resource('useraction', 'App\Http\Controllers\UserActionsController');
    Route::post('useraction_mass_destroy', ['uses' => 'App\Http\Controllers\UserActionsController@massDestroy', 'as' => 'useraction.mass_destroy']);
    Route::get('useraction_deleteall', [UserActionsController::class, 'DeleteAll'])->name('useraction.DeleteAll');

    //AppModule
    Route::resource('appmodule', 'App\Http\Controllers\AppModulesController');
    Route::post('appmodule_mass_destroy', [AppModulesController::class, 'massDestroy'])->name('appmodule.mass_destroy');
    Route::post('/check-table', [AppModulesController::class, 'checkModuleName'])->name('check.table');
    Route::post('/create-module', [AppModulesController::class, 'createNewModule'])->name('appmodule.createNewModule');
    Route::post('/migrate-module{id}', [AppModulesController::class, 'migrateNewModule'])->name('appmodule.migrateModule');
    Route::post('/appmodule-mcv{id}', [AppModulesController::class, 'createModuleMCV'])->name('appmodule.mcv');
    Route::post('/migrate-mcv{id}', [AppModulesController::class, 'migrateMCV'])->name('appmodule.migrateMCV');
    Route::post('/change-status{id}', [AppModulesController::class, 'changeStatus'])->name('appmodule.changeStatus');

    //Email Log
    Route::resource('emaillog', 'App\Http\Controllers\EmailLogsController');
    Route::get('emaillog_deleteall', [EmailLogsController::class, 'DeleteAll'])->name('emaillog.DeleteAll');
    /*Route::get('/emaillogs', function () {
        $emaillogs = \App\Models\EmailLog::latest()->take(10)->get();
        return view('email.index', compact('emaillogs'));
    })->name('email.logs');*/

    /*Manual Cron*/
    Route::get('cronjob_todo', function () {
        if (Auth::user()->role_id == 1) {
            Artisan::call('check:todo-alerts'); // Run the command
            // Auth::guard('web')->logout(); // Uncomment this if you want the user to log out after running the command manually
            return redirect()->back()->with('success', __('Completed With Success'));
        }else{
            return redirect()->back()->with('error', __('This Command Is Prohibited'));
        }
    })->middleware(['auth', 'verified'])->name('cronjob_todo');
    Route::get('cronjob_task', function () {
        if (Auth::user()->role_id == 1) {
            Artisan::call('check:task-alerts'); // Run the command
            // Auth::guard('web')->logout(); // Uncomment this if you want the user to log out after running the command manually
            return redirect()->back()->with('success', __('Completed With Success'));
        }else{
            return redirect()->back()->with('error', __('This Command Is Prohibited'));
        }
    })->middleware(['auth', 'verified'])->name('cronjob_task');
    Route::get('cronjob_project', function () {
        if (Auth::user()->role_id == 1) {
            Artisan::call('check:project-alerts'); // Run the command
            // Auth::guard('web')->logout(); // Uncomment this if you want the user to log out after running the command manually
            return redirect()->back()->with('success', __('Completed With Success'));
        }else{
            return redirect()->back()->with('error', __('This Command Is Prohibited'));
        }
    })->middleware(['auth', 'verified'])->name('cronjob_project');
    Route::get('cronjob_invoice', function () {
        if (Auth::user()->role_id == 1) {
            Artisan::call('check:invoice-alerts'); // Run the command
            // Auth::guard('web')->logout(); // Uncomment this if you want the user to log out after running the command manually
            return redirect()->back()->with('success', __('Completed With Success'));
        }else{
            return redirect()->back()->with('error', __('This Command Is Prohibited'));
        }
    })->middleware(['auth', 'verified'])->name('cronjob_invoice');

    /*Cron Task*/
    Route::get('/run-cron', function () {
        $token = request('token');
        // $expected = getGeneralSetting('cron_secret_key');
        $expected = General::first()->cron_secret_key;
        $cronjobstatus = General::orderBy('id', 'desc')->value('cron_job_status');

        \Log::info('Received cron token: ' . $token);
        \Log::info('Expected cron token: ' . $expected);

        if ($token !== $expected) {
            \Log::warning('Unauthorized access attempt to /run-cron');
            abort(403, 'Unauthorized access attempt to run');
        }elseif ($cronjobstatus === 'Enabled') {

            \Artisan::call('check:invoice-alerts');
            \Artisan::call('check:project-alerts');
            \Artisan::call('check:task-alerts');
            \Artisan::call('check:todo-alerts');
            \Artisan::call('run:updatecleanup');
            \Artisan::call('run:artisancommands');

            // Log the email
            $userEmailLog = User::where('id', Auth::user()->id)->value('email');
            EmailLog::create([
                'to_email' => $userEmailLog,
                'subject' => 'Cron Executed Manually',
                'status' => 'Sent',
                'sent_at' => now(),
                'created_by' => auth()->user()->id,
            ]);

            \Log::warning('The Cron for route /run-cron has been executed manually!');
            return 'Cron executed! Check Email Logs page for Alerts!';

        }else{
            \Log::warning('The Cron Job Status route /run-cron is Disabled!');
        }

    })->middleware(['auth', 'verified'])->name('run-cron');

    //CreditNote
    Route::resource('creditnote', 'App\Http\Controllers\CreditNotesController');
    Route::post('creditnote_mass_destroy', [CreditNotesController::class, 'massDestroy'])->name('creditnote.mass_destroy');
    Route::get('/creditnote/{id}/pdf', [CreditNotesController::class, 'generatePDF'])->name('creditnote.generatePDF');
    Route::get('/creditnote/{id}/items', [CreditNotesController::class, 'getItems'])->name('creditnote.items');
    // For loading invoice data into the modal
    Route::get('/creditnote/{id}/showModal', [CreditNotesController::class, 'showModal'])->name('creditnote.showModal');
    // For applying the credit note to the invoice
    Route::post('/creditnote/apply-invoice', [CreditNotesController::class, 'applyInvoice'])->name('creditnote.applyInvoice');
    Route::get('/creditnote-invoice-item-qty', [CreditNotesController::class, 'getInvoiceItemQty'])->name('creditnote.itemqty');
    Route::get('/creditnote-invoice-due/{id}', [CreditNotesController::class, 'getCreditNoteInvoiceDue'])->name('creditnote.invoiceDue');
    Route::get('/creditnote-invoiceselection-due/{id}', [CreditNotesController::class, 'getCreditNoteInvoiceSelectionDue'])->name('creditnote.invoiceSelectionDue');

    //CreditNoteItem
    Route::resource('creditnoteitem', 'App\Http\Controllers\CreditNoteItemsController');

    //Payment
    Route::resource('payment', 'App\Http\Controllers\PaymentsController');
    Route::get('/payment-invoice-due/{id}', [PaymentsController::class, 'getInvoiceDue'])->name('payment.invoiceDue');

});

require __DIR__.'/auth.php';
