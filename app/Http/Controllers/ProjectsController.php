<?php

namespace App\Http\Controllers;

//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use App\Services\IconService;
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
    public function index(IconService $iconService)
    {
        //
        $projects = Project::mineOrAssigned()->orderBy('id', 'desc')->get();
        
        $statuses = ['Not Started', 'In Progress', 'On Hold', 'Cancelled', 'Finished'];

        $projectCounts = Project::mineOrAssigned()->selectRaw('stage, COUNT(*) as total')->whereIn('stage', $statuses)->groupBy('stage')->pluck('total', 'stage');

        // Access safely
        $projects_Not_Started  = $projectCounts['Not Started']  ?? 0;
        $projects_In_Progress  = $projectCounts['In Progress'] ?? 0;
        $projects_On_Hold      = $projectCounts['On Hold']     ?? 0;
        $projects_Cancelled    = $projectCounts['Cancelled']   ?? 0;
        $projects_Finished     = $projectCounts['Finished']    ?? 0;

        $iconview   = $iconService->get('bi bi-binoculars');
        $iconedit   = $iconService->get('bi bi-pencil-square');
        $icondelete = $iconService->get('bi bi-trash3-fill');

        return view('project.index', compact('projects', 'projects_Not_Started', 'projects_In_Progress', 'projects_On_Hold', 'projects_Cancelled', 'projects_Finished', 'iconview', 'iconedit', 'icondelete'));
    }

    /**
     * Display a listing of the resource by selection.
     */
    public function indexSelection(Request $request, IconService $iconService)
    {
        //
        $projects_Selection = Request::get('selection');

        // We need orWhere because the Dashboard send the status as Selection
        $projects = Project::mineOrAssigned()->where('stage', $projects_Selection)->orWhere('status', $projects_Selection)->orderBy('id', 'asc')->get();

        $statuses = ['Not Started', 'In Progress', 'On Hold', 'Cancelled', 'Finished'];

        $projectCounts = Project::mineOrAssigned()->selectRaw('stage, COUNT(*) as total')->whereIn('stage', $statuses)->groupBy('stage')->pluck('total', 'stage');

        // Access safely
        $projects_Not_Started  = $projectCounts['Not Started']  ?? 0;
        $projects_In_Progress  = $projectCounts['In Progress'] ?? 0;
        $projects_On_Hold      = $projectCounts['On Hold']     ?? 0;
        $projects_Cancelled    = $projectCounts['Cancelled']   ?? 0;
        $projects_Finished     = $projectCounts['Finished']    ?? 0;

        $iconview   = $iconService->get('bi bi-binoculars');
        $iconedit   = $iconService->get('bi bi-pencil-square');
        $icondelete = $iconService->get('bi bi-trash3-fill');

        return view('project.index', compact('projects', 'projects_Not_Started', 'projects_In_Progress', 'projects_On_Hold', 'projects_Cancelled', 'projects_Finished', 'iconview', 'iconedit', 'icondelete'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $projects = Project::active()->orderBy('id', 'desc')->get();
        $customers = Customer::active()->orderBy('id', 'desc')->get();
        $users = User::active()->team()->orderBy('id', 'desc')->get();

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
        $request->end_date = Request::get('end_date') .' ' . '23:59:59';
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
        $users = User::active()->team()->orderBy('id', 'desc')->get();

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
        $request->end_date = Request::get('end_date') .' ' . '23:59:59';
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
            if ($projects->created_by == Auth::user()->id) {
                $projects->delete();

                return redirect()->route('project.index')->with('success', __('Deleted Successfully'));

            }else{
            
                return redirect()->back()->with('error', __('Delete record is not allowed if is not created by you!'));

            }
            
        }        
    }

    public function changeProjectStatus(Request $request, $id)
    {
        $request = Project::findOrFail($id);
        $request->status = Request::get('status');
        //dd($request->status);

        $request->save();

        return redirect()->back()->with('success', 'The record was saved!');
    }

    public function cloneProject(string $id)
    {
        //
        $project = Project::findOrFail($id);
        $createdby = Auth::user()->id;
        $updatedby = Auth::user()->id;
        $createdat = Now();
        $updatedat = Now();
        $projectame = $project->name . '_' .'copy';

        //dd($projectid);

        DB::insert('INSERT INTO projects (name, customer_id, assigned_to, billingtype, pvalue, ehours, start_date, end_date, status, stage, description, project_terms, created_by, updated_by, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', array($projectame, $project->customer_id, $project->assigned_to, $project->billingtype, $project->pvalue, $project->ehours, $project->start_date, $project->end_date, $project->status, $project->stage, $project->description, $project->project_terms, $createdby, $updatedby, $createdat, $updatedat));

        return redirect()->back()->with('success', 'Clone executed with success!');
    }
}
