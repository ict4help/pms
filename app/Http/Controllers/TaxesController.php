<?php

namespace App\Http\Controllers;

//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use App\Models\Tax;
use DB;
use Auth;

class TaxesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $taxes = Tax::orderBy('id', 'asc')->get();
        $iconview = DB::table('icons')->where('iconcode', 'bi bi-binoculars')->value('iconcode');
        $iconedit = DB::table('icons')->where('iconcode', 'bi bi-pencil-square')->value('iconcode');
        $icondelete = DB::table('icons')->where('iconcode', 'bi bi-trash3-fill')->value('iconcode');

        return view('tax.index', compact('taxes', 'iconview', 'iconedit', 'icondelete'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //

        return view('tax.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request = new Tax;

        $request->taxname = Request::get('taxname');        
        $request->taxrate = Request::get('taxrate');
        $request->status = Request::get('status');
        $request->created_by = Auth::user()->id;

        $request->save();

        return redirect()->route('tax.index')->with('success', 'The record was saved!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $taxes = Tax::findOrFail($id);

        return view('tax.show', compact('taxes'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $taxes = Tax::findOrFail($id);

        return view('tax.edit', compact('taxes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $request = Tax::findOrFail($id);

        $request->taxname = Request::get('taxname');        
        $request->taxrate = Request::get('taxrate');
        $request->status = Request::get('status');
        $request->updated_by = Auth::user()->id;

        $request->save();

        return redirect()->route('tax.index')->with('success', 'The record was updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $taxes = Tax::findOrFail($id);

        if ($taxes->created_by == Auth::user()->id OR Auth::user()->role_id == '1') {
            $taxes->delete();

        }else{
        
            return redirect()->back()->with('error', __('Delete record is not allowed if is not created by you!'));

        }

        return redirect()->route('tax.index')->with('success', __('Deleted Successfully'));
    }
}
