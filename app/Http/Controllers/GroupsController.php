<?php

namespace App\Http\Controllers;

//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use App\Models\Item;
use App\Models\Tax;
use App\Models\Group;
use App\Models\IconIndexPage;
use DB;
use Auth;

class GroupsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $groups = Group::orderBy('id', 'desc')->get();
        $icons = IconIndexPage::whereIn('iconcode', ['bi bi-binoculars','bi bi-pencil-square','bi bi-trash3-fill',])->pluck('iconcode', 'iconcode');
        $iconview   = $icons['bi bi-binoculars'];
        $iconedit   = $icons['bi bi-pencil-square'];
        $icondelete = $icons['bi bi-trash3-fill'];

        return view('group.index', compact('groups', 'iconview', 'iconedit', 'icondelete'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //

        return view('group.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request = new Group;

        $request->group_name = Request::get('group_name');
        $request->status = Request::get('status');
        $request->created_by = Auth::user()->id;

        $request->save();

        return redirect()->route('group.index')->with('success', 'The record was saved!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $groups = Group::findOrFail($id);

        return view('group.show', compact('groups'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $groups = Group::findOrFail($id);

        return view('group.edit', compact('groups'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $request = Group::findOrFail($id);

        $request->group_name = Request::get('group_name');
        $request->status = Request::get('status');
        $request->updated_by = Auth::user()->id;

        $request->save();

        return redirect()->route('group.index')->with('success', 'The record was updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $groups = Group::findOrFail($id);

        if ($groups->created_by == Auth::user()->id) {
            $groups->delete();

            return redirect()->route('group.index')->with('success', __('Deleted Successfully'));

        }else{
        
            return redirect()->back()->with('error', __('Delete record is not allowed if is not created by you!'));

        }

    }
}
