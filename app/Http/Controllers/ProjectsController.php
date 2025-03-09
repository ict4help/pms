<?php

namespace App\Http\Controllers;

//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use App\Models\Project;
use App\Models\Task;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\User;
use DB;
use Auth;

class ProjectsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        if (Project::isAdmin()) {
            $projects = Project::orderBy('id', 'desc')->get();
            $projects_Not_Started  = Project::where('stage', 'Not Started')->orderBy('id', 'asc')->count();
            $projects_In_Progress  = Project::where('stage', 'In Progress')->orderBy('id', 'asc')->count();
            $projects_On_Hold  = Project::where('stage', 'On Hold')->orderBy('id', 'asc')->count();
            $projects_Cancelled  = Project::where('stage', 'Cancelled')->orderBy('id', 'asc')->count();
            $projects_Finished  = Project::where('stage', 'Finished')->orderBy('id', 'asc')->count();
        } elseif (Project::isUser()) {
            $projects = Project::where('assigned_to', Auth::user()->id)->orderBy('id', 'desc')->get();
            $projects_Not_Started  = Project::where('assigned_to', Auth::user()->id)->where('stage', 'Not Started')->orderBy('id', 'asc')->count();
            $projects_In_Progress  = Project::where('assigned_to', Auth::user()->id)->where('stage', 'In Progress')->orderBy('id', 'asc')->count();
            $projects_On_Hold  = Project::where('assigned_to', Auth::user()->id)->where('stage', 'On Hold')->orderBy('id', 'asc')->count();
            $projects_Cancelled  = Project::where('assigned_to', Auth::user()->id)->where('stage', 'Cancelled')->orderBy('id', 'asc')->count();
            $projects_Finished  = Project::where('assigned_to', Auth::user()->id)->where('stage', 'Finished')->orderBy('id', 'asc')->count();
        } else{
            $projects = Project::orderBy('id', 'desc')->get();
            $projects_Not_Started  = Project::where('assigned_to', Auth::user()->id)->where('stage', 'Not Started')->orderBy('id', 'asc')->count();
            $projects_In_Progress  = Project::where('assigned_to', Auth::user()->id)->where('stage', 'In Progress')->orderBy('id', 'asc')->count();
            $projects_On_Hold  = Project::where('assigned_to', Auth::user()->id)->where('stage', 'On Hold')->orderBy('id', 'asc')->count();
            $projects_Cancelled  = Project::where('assigned_to', Auth::user()->id)->where('stage', 'Cancelled')->orderBy('id', 'asc')->count();
            $projects_Finished  = Project::where('assigned_to', Auth::user()->id)->where('stage', 'Finished')->orderBy('id', 'asc')->count();
        }

        $iconview = DB::table('icons')->value('icon_view');
        $iconedit = DB::table('icons')->value('icon_edit');
        $icondelete = DB::table('icons')->value('icon_delete');

        return view('project.index', compact('projects', 'projects_Not_Started', 'projects_In_Progress', 'projects_On_Hold', 'projects_Cancelled', 'projects_Finished', 'iconview', 'iconedit', 'icondelete'));
    }

    /**
     * Display a listing of the resource by selection.
     */
    public function indexSelection(Request $request)
    {
        //
        $projects_Selection = Request::get('selection');
        if (Project::isAdmin()) {
            $projects = Project::where('stage', $projects_Selection)->orderBy('id', 'asc')->get();
            $projects_Not_Started  = Project::where('stage', 'Not Started')->orderBy('id', 'asc')->count();
            $projects_In_Progress  = Project::where('stage', 'In Progress')->orderBy('id', 'asc')->count();
            $projects_On_Hold  = Project::where('stage', 'On Hold')->orderBy('id', 'asc')->count();
            $projects_Cancelled  = Project::where('stage', 'Cancelled')->orderBy('id', 'asc')->count();
            $projects_Finished  = Project::where('stage', 'Finished')->orderBy('id', 'asc')->count();
        } elseif (Project::isUser()) {
            $projects = Project::where('assigned_to', Auth::user()->id)->where('stage', $projects_Selection)->orderBy('id', 'asc')->get();
            $projects_Not_Started  = Project::where('assigned_to', Auth::user()->id)->where('stage', 'Not Started')->orderBy('id', 'asc')->count();
            $projects_In_Progress  = Project::where('assigned_to', Auth::user()->id)->where('stage', 'In Progress')->orderBy('id', 'asc')->count();
            $projects_On_Hold  = Project::where('assigned_to', Auth::user()->id)->where('stage', 'On Hold')->orderBy('id', 'asc')->count();
            $projects_Cancelled  = Project::where('assigned_to', Auth::user()->id)->where('stage', 'Cancelled')->orderBy('id', 'asc')->count();
            $projects_Finished  = Project::where('assigned_to', Auth::user()->id)->where('stage', 'Finished')->orderBy('id', 'asc')->count();
        } else{}

        $iconview = DB::table('icons')->value('icon_view');
        $iconedit = DB::table('icons')->value('icon_edit');
        $icondelete = DB::table('icons')->value('icon_delete');

        return view('project.index', compact('projects', 'projects_Not_Started', 'projects_In_Progress', 'projects_On_Hold', 'projects_Cancelled', 'projects_Finished', 'iconview', 'iconedit', 'icondelete'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $projects = Project::where('status', 'Active')->orderBy('id', 'desc')->get();
        $customers = Customer::where('status', 'Active')->orderBy('id', 'desc')->get();
        $users = User::where('status', 'Active')->orderBy('id', 'desc')->get();

        return view('project.create', compact('projects', 'customers', 'users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request = new Project;

        $request->name = Request::get('name');
        $request->customer_id = Request::get('customer_id');
        $request->assigned_to = Request::get('assigned_to');
        $request->billingtype = Request::get('billingtype');
        $request->pvalue = Request::get('pvalue');
        $request->ehours = Request::get('ehours');
        $request->start_date = Request::get('start_date') .' ' . '00:00:00'; //we use time for calendar
        $request->end_date = Request::get('end_date') .' ' . '23:00:00';
        $request->stage = Request::get('stage');
        $request->status = Request::get('status');
        $request->description = Request::get('description');
        $request->project_terms = Request::get('project_terms');
        $request->created_by = Auth::user()->id;

        $request->save();

        return redirect()->route('project.index')->with('success', 'The record was saved!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $projects = Project::findOrFail($id);
        $customers = Customer::orderBy('id', 'desc')->get();
        $users = User::orderBy('id', 'desc')->get();

        return view('project.show', compact('projects', 'customers', 'users'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $projects = Project::findOrFail($id);
        $customers = Customer::orderBy('id', 'desc')->get();
        $users = User::orderBy('id', 'desc')->get();

        return view('project.edit', compact('projects', 'customers', 'users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $request = Project::findOrFail($id);

        $request->name = Request::get('name');
        $request->customer_id = Request::get('customer_id');
        $request->assigned_to = Request::get('assigned_to');
        $request->billingtype = Request::get('billingtype');
        $request->pvalue = Request::get('pvalue');
        $request->ehours = Request::get('ehours');
        $request->start_date = Request::get('start_date') .' ' . '00:00:00'; //we use time for calendar
        $request->end_date = Request::get('end_date') .' ' . '23:00:00';
        $request->stage = Request::get('stage');
        $request->status = Request::get('status');
        $request->description = Request::get('description');
        $request->project_terms = Request::get('project_terms');
        $request->updated_by = Auth::user()->id;

        $request->save();

        return redirect()->route('project.index')->with('success', 'The record was updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $projects = Project::findOrFail($id);

        $invoice = Invoice::where('project_id', $id)->value('id');
        $task = Task::where('related_app', $id)->value('id');
        //dd($task);

        if ($invoice != null OR $task != null) {
            return redirect()->back()->with('error', __('The project cannot be deleted because exist a record with it in the Invoice or Task...'));
        }else{
            if ($projects->created_by == Auth::user()->id OR Auth::user()->role_id == '1') {
            $projects->delete();

            }else{
            
                return redirect()->back()->with('error', __('Delete record is not allowed if is not created by you!'));

            }

            return redirect()->route('project.index')->with('success', __('Deleted Successfully'));
        }        
    }
}
