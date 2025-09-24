<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
//use Illuminate\Support\Facades\Request;
use App\Models\MCV;
use DB;
use Auth;

class MCVsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $mcvs = MCV::orderBy('id', 'desc')->get();
        $iconview = DB::table('icons')->where('iconcode', 'bi bi-binoculars')->value('iconcode');
        $iconedit = DB::table('icons')->where('iconcode', 'bi bi-pencil-square')->value('iconcode');
        $icondelete = DB::table('icons')->where('iconcode', 'bi bi-trash3-fill')->value('iconcode');

        return view('mcv.index', compact('mcvs', 'iconview', 'iconedit', 'icondelete'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //

        return view('mcv.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            'controller' => ['unique:'.MCV::class],
            'model' => ['unique:'.MCV::class],
            'view' => ['unique:'.MCV::class],
            'table' => ['unique:'.MCV::class],
        ]);

        MCV::create($request->all());

        return redirect()->route('mcv.index')->with('success', 'The record was saved!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $mcvs = MCV::findOrFail($id);

        return view('mcv.show', compact('mcvs'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $mcvs = MCV::findOrFail($id);

        return view('mcv.edit', compact('mcvs'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $mcvs = MCV::findOrFail($id);
        $mcvs->update($request->all());

        return redirect()->route('mcv.index')->with('success', 'The record was updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $mcvs = MCV::findOrFail($id);

        if ($mcvs->created_by == Auth::user()->id OR Auth::user()->role_id == '1') {
            $mcvs->delete();
            return redirect()->route('mcv.index')->with('success', __('Deleted Successfully'));
        }else{        
            return redirect()->back()->with('error', __('Delete record is not allowed if is not created by you!'));
        }        
    }
}
