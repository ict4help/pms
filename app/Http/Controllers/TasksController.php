<?php

namespace App\Http\Controllers;

//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Schema;
use App\Models\Task;
use App\Models\Application;
use App\Models\Item;
use App\Models\User;
use DB;
use Auth;

class TasksController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $iconview = DB::table('icons')->where('iconcode', 'bi bi-binoculars')->value('iconcode');
        $iconedit = DB::table('icons')->where('iconcode', 'bi bi-pencil-square')->value('iconcode');
        $icondelete = DB::table('icons')->where('iconcode', 'bi bi-trash3-fill')->value('iconcode');
        
        if (Auth::user()->role_id == 1) {
            $tasks = Task::orderBy('id', 'desc')->get();
            $tasks_Not_Started  = Task::where('activity', 'Not Started')->orderBy('id', 'asc')->count();
            $tasks_In_Progress  = Task::where('activity', 'In Progress')->orderBy('id', 'asc')->count();
            $tasks_Complete  = Task::where('activity', 'Complete')->orderBy('id', 'asc')->count();
        } else {
            $tasks = Task::where('assigned_to', Auth::user()->id)->orWhere('created_by', Auth::user()->id)->orderBy('id', 'desc')->get();
            $tasks_Not_Started  = Task::where('assigned_to', Auth::user()->id)->where('activity', 'Not Started')->orderBy('id', 'asc')->count();
            $tasks_In_Progress  = Task::where('assigned_to', Auth::user()->id)->where('activity', 'In Progress')->orderBy('id', 'asc')->count();
            $tasks_Complete  = Task::where('assigned_to', Auth::user()->id)->where('activity', 'Complete')->orderBy('id', 'asc')->count();
        }

        return view('task.index', compact('tasks', 'iconview', 'iconedit', 'icondelete', 'tasks_Not_Started', 'tasks_In_Progress', 'tasks_Complete'));
    }

    /**
     * Display a listing of the resource by selection.
     */
    public function indexSelection(Request $request)
    {
        //
        $tasks_Selection = Request::get('selection');
        if (Task::isAdmin()) {
            $tasks = Task::where('activity', $tasks_Selection)->orderBy('id', 'asc')->get();
            $tasks_Not_Started  = Task::where('activity', 'Not Started')->orderBy('id', 'asc')->count();
            $tasks_In_Progress  = Task::where('activity', 'In Progress')->orderBy('id', 'asc')->count();
            $tasks_Complete  = Task::where('activity', 'Complete')->orderBy('id', 'asc')->count();
        } elseif (Task::isUser()) {
            $tasks = Task::where('assigned_to', Auth::user()->id)->where('activity', $tasks_Selection)->orderBy('id', 'asc')->get();
            $tasks_Not_Started  = Task::where('assigned_to', Auth::user()->id)->where('activity', 'Not Started')->orderBy('id', 'asc')->count();
            $tasks_In_Progress  = Task::where('assigned_to', Auth::user()->id)->where('activity', 'In Progress')->orderBy('id', 'asc')->count();
            $tasks_Complete  = Task::where('assigned_to', Auth::user()->id)->where('activity', 'Complete')->orderBy('id', 'asc')->count();
        } else{}
        
        //$tasks = Task::orderBy('id', 'asc')->get();
        $iconview = DB::table('icons')->where('iconcode', 'bi bi-binoculars')->value('iconcode');
        $iconedit = DB::table('icons')->where('iconcode', 'bi bi-pencil-square')->value('iconcode');
        $icondelete = DB::table('icons')->where('iconcode', 'bi bi-trash3-fill')->value('iconcode');

        return view('task.index', compact('tasks', 'iconview', 'iconedit', 'icondelete', 'tasks_Not_Started', 'tasks_In_Progress', 'tasks_Complete'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $apps = Application::where('status', 'Enabled')->where('task', 'YES')->orderBy('id', 'desc')->get();
        $users = User::where('status', 'Active')->orderBy('id', 'desc')->get();
        $items = Item::where('status', 'Active')->orderBy('id', 'desc')->get();

        return view('task.create', compact('apps', 'users', 'items'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request = new Task;

        $request->subject = Request::get('subject');        
        $request->start_date = Request::get('start_date') .' ' . '00:00:00'; //we use time for calendar
        $request->end_date = Request::get('end_date') .' ' . '23:00:00';     
        $request->priority = Request::get('priority');
        $request->related_app = Request::get('related_app');
        $request->related_app_content = Request::get('related_app_content');         
        $request->assigned_to = Request::get('assigned_to');
        $request->activity = Request::get('activity');
        $request->status = Request::get('status');
        $request->note = Request::get('note');
        $request->created_by = Auth::user()->id;

        $request->save();

        return redirect()->route('task.index')->with('success', 'The record was saved!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $task = Task::findOrFail($id);
        $relatedapptable = Application::where('id', $task->related_app)->value('apptable');

        // Get all column names from the table
        $columns = Schema::getColumnListing($relatedapptable);
        // Get the first column that's not 'id'
        $firstContentColumn = collect($columns)->filter(fn($col) => $col !== 'id')->first();
        // Get the row based on related_app_content
        $record = DB::table($relatedapptable)->where('id', $task->related_app_content)->first();
        // Get the value of the first non-id column
        $relatedAppContent = $record ? $record->$firstContentColumn : null;
        $apps = Application::where('status', 'Enabled')->where('task', 'YES')->orderBy('id', 'desc')->get();
        $users = User::orderBy('id', 'desc')->get();

        return view('task.show', compact('task', 'relatedAppContent', 'apps', 'users'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $task = Task::findOrFail($id);
        $relatedapptable = Application::where('id', $task->related_app)->value('apptable');

        // Get all column names from the table
        $columns = Schema::getColumnListing($relatedapptable);
        // Get the first column that's not 'id'
        $firstContentColumn = collect($columns)->filter(fn($col) => $col !== 'id')->first();
        // Get the row based on related_app_content
        $record = DB::table($relatedapptable)->where('id', $task->related_app_content)->first();
        // Get the value of the first non-id column
        $relatedAppContent = $record ? $record->$firstContentColumn : null;

        $apps = Application::where('status', 'Enabled')->where('task', 'YES')->orderBy('id', 'desc')->get();
        $users = User::orderBy('id', 'desc')->get();

        //dd($relatedAppContent);

        if ($task->created_by == Auth::user()->id OR $task->assigned_to == Auth::user()->id) {
            return view('task.edit', compact('task', 'relatedAppContent', 'apps', 'users'));
        }else{            
            return redirect()->back()->with('erroroops', __('Edit record is not allowed if was not created by you or assigned to you!'));
        }        
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $request = Task::findOrFail($id);

        $request->subject = Request::get('subject');        
        $request->start_date = Request::get('start_date') .' ' . '00:00:00';
        $request->end_date = Request::get('end_date') .' ' . '23:00:00';        
        $request->priority = Request::get('priority');
        $request->related_app = Request::get('related_app');
        $request->related_app_content = Request::get('related_app_content');        
        $request->assigned_to = Request::get('assigned_to');
        $request->activity = Request::get('activity');
        $request->status = Request::get('status');
        $request->note = Request::get('note');
        $request->updated_by = Auth::user()->id;

        //dd($request->related_app_content);

        $request->save();

        return redirect()->route('task.index')->with('success', 'The record was updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $tasks = Task::findOrFail($id);

        if ($tasks->created_by == Auth::user()->id OR Auth::user()->role_id == '1') {
            $tasks->delete();
            return redirect()->route('task.index')->with('success', __('Deleted Successfully'));

        }else{
        
            return redirect()->back()->with('error', __('Delete record is not allowed if is not created by you!'));

        }        
    }

    public function getCalendarEvents(Request $request)
    {
        $tasks = Task::where('status', 'Active')
            ->where(function ($q) {
                $q->where('assigned_to', auth()->id())
                  ->orWhere('created_by', auth()->id());
            })
            ->get();        

        $events = $tasks->map(function ($task) { //keep events as variable otherwise will not work
            return [
                'title' => $task->subject, // or task name
                'start' => $task->start_date ?? $task->end_date, // use actual start date
                'end'   => $task->end_date,
                'url'   => route('task.show', $task->id),
            ];
        });

        // Or this way - works too
        /*$events = Task::where('status', 'Active')->where('assigned_to', Auth::user()->id)->orderBy('id', 'desc')->select('id', 'subject', 'related_app', 'assigned_to', 'start_date as start', 'end_date as end')->get();

        foreach($events as $event) //keep event as variable otherwise will not work
        {
            //$appname = $event->taskAppName['appname'];
            //$assignedto = $event->taskUserName['name'];
            $event->title = $event->id . ' - ' .$event->subject;
            $event->url = url('task/' . $event->id);
        }
        if ($events) {
            return $events;
        } else {}*/

        return response()->json($events);
    }

        public function changeTaskStatus(Request $request, $id)
    {
        $request = Task::findOrFail($id);
        $request->status = Request::get('status');
        //dd($request->status);
        
        if ($request->created_by == Auth::user()->id OR $request->assigned_to == Auth::user()->id) {
            $request->save();
            return redirect()->back()->with('success', 'The record was saved!');
        }else{            
            return redirect()->back()->with('erroroops', __('Changing record is not allowed if was not created by you or assigned to you!'));
        }
    }
}
