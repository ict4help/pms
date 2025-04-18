<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Dashboard;
use App\Models\User;
use App\Models\Application;
use App\Models\Customer;
use App\Models\Contact;
use App\Models\Country;
use App\Models\Currency;
use App\Models\Tax;
use App\Models\Project;
use App\Models\Task;
use App\Models\Invoice;
use App\Models\ToDo;
use App\Models\Permission;
use DB;
use Auth;

class DashboardsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $iconview = DB::table('icons')->value('icon_view');
        $iconedit = DB::table('icons')->value('icon_edit');
        $icondelete = DB::table('icons')->value('icon_delete');

        $invoicesunpaid = Invoice::where('status', 'Unpaid')->orderBy('id', 'desc')->count();
        $invoicespaid = Invoice::where('status', 'Paid')->orderBy('id', 'desc')->count();
        $invoicesoverdue = Invoice::where('status', 'Overdue')->orderBy('id', 'desc')->count();

        $users = User::orderBy('id', 'desc')->count();
            $usersactive = User::where('status', 'Active')->orderBy('id', 'desc')->count();
            $usersinactive = User::where('status', 'Inactive')->orderBy('id', 'desc')->count();
        $applications = Application::orderBy('id', 'desc')->count();
            $applicationsactive = Application::where('status', 'Enabled')->orderBy('id', 'desc')->count();
            $applicationsinactive = Application::where('status', 'Disabled')->orderBy('id', 'desc')->count();
        $customers = Customer::orderBy('id', 'desc')->count();
        $customersall = Customer::where('created_by', Auth::user()->id)->orderBy('id', 'desc')->get();
            $customersactive = Customer::where('status', 'Active')->orderBy('id', 'desc')->count();
            $customersinactive = Customer::where('status', 'Inactive')->orderBy('id', 'desc')->count();
        $contacts = Contact::orderBy('id', 'desc')->count();
            $contactsactive = Contact::where('status', 'Active')->orderBy('id', 'desc')->count();
            $contactsinactive = Contact::where('status', 'Inactive')->orderBy('id', 'desc')->count();
        $countries = Country::orderBy('id', 'desc')->count();
            $countriesactive = Country::where('status', 'Active')->orderBy('id', 'desc')->count();
            $countriesinactive = Country::where('status', 'Inactive')->orderBy('id', 'desc')->count();
        $taxes = Tax::orderBy('id', 'desc')->count();
            $taxesactive = Tax::where('status', 'Active')->orderBy('id', 'desc')->count();
            $taxesinactive = Tax::where('status', 'Inactive')->orderBy('id', 'desc')->count();
        $projects = Project::orderBy('id', 'desc')->count();
        $projectsall = Project::where('assigned_to', Auth::user()->id)->orderBy('id', 'desc')->get();
            $projectsactive = Project::where('status', 'Active')->orderBy('id', 'desc')->count();
            $projectsinactive = Project::where('status', 'Inactive')->orderBy('id', 'desc')->count();
        $tasks = Task::orderBy('id', 'desc')->count();
        $tasksall = Task::where('assigned_to', Auth::user()->id)->orderBy('id', 'desc')->get();
            $tasksactive = Task::where('status', 'Active')->orderBy('id', 'desc')->count();
            $tasksinactive = Task::where('status', 'Inactive')->orderBy('id', 'desc')->count();
        $contacts = Contact::orderBy('id', 'desc')->count();
        $contactall = Contact::where('created_by', Auth::user()->id)->orderBy('id', 'desc')->get();
            $contactsactive = Contact::where('status', 'Active')->orderBy('id', 'desc')->count();
            $contactinactive = Contact::where('status', 'Inactive')->orderBy('id', 'desc')->count();
        $todos = ToDo::orderBy('id', 'desc')->count();
        $todosall = ToDo::where('created_by', Auth::user()->id)->orderBy('id', 'desc')->get();
            $todosactive = ToDo::where('status', 'Active')->orderBy('id', 'desc')->count();
            $todosinactive = ToDo::where('status', 'Inactive')->orderBy('id', 'desc')->count();
        $myapps = Permission::where('user_id', Auth::user()->id)->orderBy('id', 'asc')->get();

        //Charts
        //https://www.chartjs.org/docs/latest/charts/doughnut.html
        //https://www.itsolutionstuff.com/post/laravel-10-chartjs-chart-example-tutorialexample.html
        $applicationschart = Application::where('status', 'Enabled')->select(DB::raw("COUNT(*) as count"), DB::raw('name'))->groupBy('name')->pluck('count', 'name');
        $appslabels = $applicationschart->keys();
        $appsdata = $applicationschart->values();
        
        $projectschart = Project::where('status', 'Active')->where('assigned_to', Auth::user()->id)->orWhere('created_by', Auth::user()->id)->select(DB::raw("COUNT(*) as count"), DB::raw('name'))->groupBy('name')->pluck('count', 'name');
        $projectslabels = $projectschart->keys();
        $projectsdata = $projectschart->values();

        $currentYear = date('Y');
        $lastYear = $currentYear - 1; // Filter for last year and current year
        $taskschart = Task::where('status', 'Active')->where('assigned_to', Auth::user()->id)->orWhere('created_by', Auth::user()->id)->whereYear('end_date', '>=', $lastYear)->select(DB::raw("COUNT(*) as count"), DB::raw("DATE_FORMAT(end_date, '%Y-%m-%d') as day"))->groupBy('id')->pluck('count', 'day');
        //$taskschart = Task::where('status', 'Active')->where('assigned_to', Auth::user()->id)->orWhere('created_by', Auth::user()->id)->whereYear('end_date', '>=', date('Y') - 1)->select(DB::raw("DATE_FORMAT(end_date, '%Y-%m-%d') as month"))->orderBy('end_date', 'ASC')->pluck('month', 'month');
        //$taskschart = Task::where('status', 'Active')->where('assigned_to', Auth::user()->id)->orWhere('created_by', Auth::user()->id)->whereYear('end_date', '>=', date('Y') - 1)->select(DB::raw("DATE_FORMAT(end_date, '%Y-%m') as month"))->orderBy('end_date', 'ASC')->get();
        $taskslabels = $taskschart->keys();
        $tasksdaychart = Task::where('status', 'Active')->where('assigned_to', Auth::user()->id)->orWhere('created_by', Auth::user()->id)->whereYear('end_date', '>=', $lastYear)->select(DB::raw("COUNT(*) as count"), DB::raw("DAY(end_date) as day"))->groupBy('id')->pluck('count', 'day');
        $tasksdata = $tasksdaychart->keys();

        $todoschart = ToDo::where('status', 'Active')->where('created_by', Auth::user()->id)->whereYear('duedate', '>=', $lastYear)->select(DB::raw("COUNT(*) as count"), DB::raw("DATE_FORMAT(duedate, '%Y-%m-%d') as day"))->groupBy('id')->pluck('count', 'day');
        $todoslabels = $todoschart->keys();
        $todosdaychart = ToDo::where('status', 'Active')->where('created_by', Auth::user()->id)->whereYear('duedate', '>=', $lastYear)->select(DB::raw("COUNT(*) as count"), DB::raw("DAY(duedate) as day"))->groupBy('id')->pluck('count', 'day');
        $todosdata = $todosdaychart->keys();

        //dd($todosdata);

        return view('dashboard.index', compact('iconview', 'iconedit', 'icondelete', 'invoicesunpaid', 'invoicespaid', 'invoicesoverdue', 'users', 'usersactive', 'usersinactive', 'applications', 'applicationsactive', 'applicationsinactive', 'customers', 'customersactive', 'customersinactive', 'contacts', 'contactsactive', 'contactsinactive', 'countries', 'countries', 'countriesactive', 'countriesinactive', 'taxes', 'taxesactive', 'taxesinactive', 'projects', 'projectsall', 'projectsactive', 'projectsinactive', 'tasks', 'tasksall', 'tasksactive', 'tasksinactive', 'contacts', 'contactall', 'contactsactive', 'contactinactive', 'customers', 'customersall', 'customersactive', 'customersinactive', 'todos', 'todosall', 'todosactive', 'todosinactive', 'myapps', 'appslabels', 'appsdata', 'projectslabels', 'projectsdata', 'taskslabels', 'tasksdata', 'todoslabels', 'todosdata'));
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
        //
    }

    // Countdown
    public function showCountdown()
    {
        $targetDate = '2024-12-25 00:00:00'; // Set your target date here
        return view('countdown', compact('targetDate'));
    }

}
