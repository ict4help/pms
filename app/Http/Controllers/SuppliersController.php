<?php

namespace App\Http\Controllers;

//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use App\Models\Supplier;
use DB;
use Auth;

class SuppliersController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $suppliers = Supplier::orderBy('id', 'asc')->get();
        $iconview = DB::table('icons')->where('iconcode', 'bi bi-binoculars')->value('iconcode');
        $iconedit = DB::table('icons')->where('iconcode', 'bi bi-pencil-square')->value('iconcode');
        $icondelete = DB::table('icons')->where('iconcode', 'bi bi-trash3-fill')->value('iconcode');

        return view('supplier.index', compact('suppliers', 'iconview', 'iconedit', 'icondelete'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //

        return view('supplier.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        Supplier::create(Request::all());
        //$request = new Supplier;

        //$request->save();

        return redirect()->route('supplier.index')->with('success', 'The record was saved!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $suppliers = Supplier::findOrFail($id);

        return view('supplier.show', compact('suppliers'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $suppliers = Supplier::findOrFail($id);

        return view('supplier.edit', compact('suppliers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $suppliers = Supplier::findOrFail($id);
        $suppliers->update(Request::all());

        //$request->save();

        return redirect()->route('supplier.index')->with('success', 'The record was updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $suppliers = Supplier::findOrFail($id);

        if ($suppliers->created_by == Auth::user()->id OR Auth::user()->role_id == '1') {
            $suppliers->delete();

        }else{
        
            return redirect()->back()->with('error', __('Delete record is not allowed if is not created by you!'));

        }

        return redirect()->route('supplier.index')->with('success', __('Deleted Successfully'));
    }
}
