<?php

namespace App\Http\Controllers;

//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use App\Models\ToDo;
use DB;
use Auth;

class ToDosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $todos = ToDo::where('created_by', Auth::user()->id)->orderBy('id', 'asc')->get();
        $iconview = DB::table('icons')->where('iconcode', 'bi bi-binoculars')->value('iconcode');
        $iconedit = DB::table('icons')->where('iconcode', 'bi bi-pencil-square')->value('iconcode');
        $icondelete = DB::table('icons')->where('iconcode', 'bi bi-trash3-fill')->value('iconcode');
        
        $todos_Active  = ToDo::where('created_by', Auth::user()->id)->where('status', 'Active')->orderBy('id', 'asc')->count();
        $todos_Inactive  = ToDo::where('created_by', Auth::user()->id)->where('status', 'Inactive')->orderBy('id', 'asc')->count();

        return view('todo.index', compact('todos', 'iconview', 'iconedit', 'icondelete', 'todos_Active', 'todos_Inactive'));
    }

    /**
     * Display a listing of the resource by selection.
     */
    public function indexSelection(Request $request)
    {
        //
        $todos_Selection = Request::get('selection');
        $todos = ToDo::where('created_by', Auth::user()->id)->where('status', $todos_Selection)->orderBy('id', 'asc')->get();
        $iconview = DB::table('icons')->where('iconcode', 'bi bi-binoculars')->value('iconcode');
        $iconedit = DB::table('icons')->where('iconcode', 'bi bi-pencil-square')->value('iconcode');
        $icondelete = DB::table('icons')->where('iconcode', 'bi bi-trash3-fill')->value('iconcode');
        $todos_Active  = ToDo::where('created_by', Auth::user()->id)->where('status', 'Active')->orderBy('id', 'asc')->count();
        $todos_Inactive  = ToDo::where('created_by', Auth::user()->id)->where('status', 'Inactive')->orderBy('id', 'asc')->count();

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
        $todo = ToDo::findOrFail($id);

        return view('todo.show', compact('todo'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $todo = ToDo::findOrFail($id);        

        if ($todo->created_by == Auth::user()->id) {
            return view('todo.edit', compact('todo'));
        }else{            
            return redirect()->back()->with('erroroops', __('Edit record is not allowed if was not created by you!'));
        }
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

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
        $todos = ToDo::findOrFail($id);

        if ($todos->created_by == Auth::user()->id) {
            $todos->delete();

        }else{
        
            return redirect()->back()->with('error', __('Delete record is not allowed if is not created by you!'));

        }

        return redirect()->route('todo.index')->with('success', __('Deleted Successfully'));
    }

    public function changeToDoStatus(Request $request, $id)
    {
        $request = ToDo::findOrFail($id);
        $todos = ToDo::orderBy('id', 'asc')->get();
        $request->status = Request::get('status');
        //dd($request->status);

        if ($request->created_by == Auth::user()->id) {
            $request->save();
            return redirect()->back()->with('success', 'The record was saved!');
        }else{            
            return redirect()->back()->with('erroroops', __('Changing record is not allowed if was not created by you or assigned to you!'));
        }
    }
}
