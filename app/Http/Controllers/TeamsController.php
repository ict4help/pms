<?php

namespace App\Http\Controllers;

//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use App\Models\Team;
use DB;
use Auth;

class TeamsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $teams = Team::orderBy('id', 'asc')->get();
        $iconview = DB::table('icons')->where('iconcode', 'bi bi-binoculars')->value('iconcode');
        $iconedit = DB::table('icons')->where('iconcode', 'bi bi-pencil-square')->value('iconcode');
        $icondelete = DB::table('icons')->where('iconcode', 'bi bi-trash3-fill')->value('iconcode');

        return view('team.index', compact('teams', 'iconview', 'iconedit', 'icondelete'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //

        return view('team.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        Team::create(Request::all());

        return redirect()->route('team.index')->with('success', 'The record was saved!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $teams = Team::findOrFail($id);

        return view('team.show', compact('teams'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $teams = Team::findOrFail($id);

        if ($teams->id == '1' OR $teams->teamname == 'IT') {
            return redirect()->back()->with('error', __('Change the Team IT is not allowed!'));
        }else{
            return view('team.edit', compact('teams'));
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $teams = Team::findOrFail($id);
        $teams->update(Request::all());

        return redirect()->route('team.index')->with('success', 'The record was updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $teams = Team::findOrFail($id);

        if ($teams->id == '1' OR $teams->teamname == 'IT') {
            return redirect()->back()->with('error', __('Delete the Team IT is not allowed!'));
        }else{
            if (Auth::user()->role_id == '1' OR Auth::user()->team_id == $id) {
                
                $teams->delete();

            }else{
            
                return redirect()->back()->with('error', __('Delete record is not allowed if you are not SuperAdmin or be Admin of the Team!'));

            }
        }

        return redirect()->route('team.index')->with('success', __('Deleted Successfully'));
    }
}
