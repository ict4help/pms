<?php

namespace App\Http\Controllers;

//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use App\Services\IconService;
use App\Models\ToDo;
use DB;
use Auth;

class ToDosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(IconService $iconService)
    {
        $todos = ToDo::mine()->orderBy('id', 'asc')->get();
        
        $activities = ['Active', 'Inactive'];
        $taskCounts = ToDo::mine()->whereIn('status', $activities)->selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');
        $todos_Active = $taskCounts['Active'] ?? 0;
        $todos_Inactive    = $taskCounts['Inactive'] ?? 0;

        $iconview   = $iconService->get('bi bi-binoculars');
        $iconedit   = $iconService->get('bi bi-pencil-square');
        $icondelete = $iconService->get('bi bi-trash3-fill');

        return view('todo.index', compact('todos', 'iconview', 'iconedit', 'icondelete', 'todos_Active', 'todos_Inactive'));
    }

    /**
     * Display a listing of the resource by selection.
     */
    public function indexSelection(Request $request, IconService $iconService)
    {
        //
        $todos_Selection = Request::get('selection');

        $todos = ToDo::mine()->where('status', $todos_Selection)->orderBy('id', 'asc')->get();

        $activities = ['Active', 'Inactive'];
        $taskCounts = ToDo::mine()->whereIn('status', $activities)->selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');
        $todos_Active = $taskCounts['Active'] ?? 0;
        $todos_Inactive    = $taskCounts['Inactive'] ?? 0;

        $iconview   = $iconService->get('bi bi-binoculars');
        $iconedit   = $iconService->get('bi bi-pencil-square');
        $icondelete = $iconService->get('bi bi-trash3-fill');

        return view('todo.index', compact('todos', 'iconview', 'iconedit', 'icondelete', 'todos_Active', 'todos_Inactive'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('todo.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request = new ToDo;

        $request->title = Request::get('title');
        $request->duedate = Request::get('duedate');
        $request->status = Request::get('status');
        $request->description = Request::get('description');
        $request->created_by = Auth::user()->id;

        $request->save();

        return redirect()->route('todo.index')->with('success', 'The record was saved!');
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        $todo = ToDo::mine()->findOrFail($id);

        return view('todo.show', compact('todo'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $todo = ToDo::mine()->findOrFail($id);

        return view('todo.edit', compact('todo'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //
        $todos = ToDo::findOrFail($id);
        $todos->update(Request::all());

        return redirect()->route('todo.index')->with('success', 'The record was updated!');
    }

    public function changeToDoStatus(Request $request, $id)
    {
        $request = ToDo::findOrFail($id);
        $request->status = Request::get('status');
        //dd($request->status);

        $request->save();

        return redirect()->back()->with('success', 'The record was saved!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
        $todos = ToDo::findOrFail($id);

        if ($todos->created_by == Auth::user()->id) {
            $todos->delete();

            return redirect()->route('todo.index')->with('success', __('Deleted Successfully'));

        }else{
        
            return redirect()->back()->with('error', __('Delete record is not allowed if is not created by you!'));

        }
        
    }

    public function cloneToDo(string $id)
    {
        //
        $todo = ToDo::findOrFail($id);
        $createdby = Auth::user()->id;
        $updatedby = Auth::user()->id;
        $createdat = Now();
        $updatedat = Now();
        $todotitle = $todo->title . '_' .'copy';

        DB::insert('INSERT INTO todos (title, duedate, status, description, created_by, updated_by, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?)', array($todotitle, $todo->duedate, $todo->status, $todo->description, $createdby, $updatedby, $createdat, $updatedat));

        return redirect()->back()->with('success', 'Clone executed with success!');
    }
}
