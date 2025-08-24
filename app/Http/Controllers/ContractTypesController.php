<?php

namespace App\Http\Controllers;

//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use App\Models\ContractType;
use DB;
use Auth;

class ContractTypesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $contracttypes = ContractType::orderBy('id', 'asc')->get();
        $iconview = DB::table('icons')->where('iconcode', 'bi bi-binoculars')->value('iconcode');
        $iconedit = DB::table('icons')->where('iconcode', 'bi bi-pencil-square')->value('iconcode');
        $icondelete = DB::table('icons')->where('iconcode', 'bi bi-trash3-fill')->value('iconcode');

        return view('contracttype.index', compact('contracttypes', 'iconview', 'iconedit', 'icondelete'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //

        return view('contracttype.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request = new ContractType;

        $request->ctypename = Request::get('ctypename');
        $request->status = Request::get('status');
        $request->created_by = Auth::user()->id;

        $request->save();

        return redirect()->route('contracttype.index')->with('success', 'The record was saved!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $contracttypes = ContractType::findOrFail($id);

        return view('contracttype.show', compact('contracttypes'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $contracttypes = ContractType::findOrFail($id);

        return view('contracttype.edit', compact('contracttypes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $request = ContractType::findOrFail($id);

        $request->ctypename = Request::get('ctypename');
        $request->status = Request::get('status');
        $request->updated_by = Auth::user()->id;

        $request->save();

        return redirect()->route('contracttype.index')->with('success', 'The record was updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $contracttypes = ContractType::findOrFail($id);

        if ($contracttypes->created_by == Auth::user()->id OR Auth::user()->role_id == '1') {
            $contracttypes->delete();

        }else{
        
            return redirect()->back()->with('error', __('Delete record is not allowed if is not created by you!'));

        }

        return redirect()->route('contracttype.index')->with('success', __('Deleted Successfully'));
    }
}
