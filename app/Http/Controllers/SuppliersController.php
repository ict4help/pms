<?php

namespace App\Http\Controllers;

//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use App\Models\Supplier;
use App\Models\IconIndexPage;
use App\Models\Country;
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
        $icons = IconIndexPage::whereIn('iconcode', ['bi bi-binoculars','bi bi-pencil-square','bi bi-trash3-fill',])->pluck('iconcode', 'iconcode');
        $iconview   = $icons['bi bi-binoculars'];
        $iconedit   = $icons['bi bi-pencil-square'];
        $icondelete = $icons['bi bi-trash3-fill'];

        return view('supplier.index', compact('suppliers', 'iconview', 'iconedit', 'icondelete'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $countries = Country::orderBy('id', 'desc')->get();

        return view('supplier.create', compact('countries'));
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
        $supplier = Supplier::findOrFail($id);
        $countries = Country::orderBy('id', 'desc')->get();

        return view('supplier.show', compact('supplier', 'countries'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $supplier = Supplier::findOrFail($id);
        $countries = Country::orderBy('id', 'desc')->get();

        return view('supplier.edit', compact('supplier', 'countries'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $supplier = Supplier::findOrFail($id);
        $supplier->update(Request::all());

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

        if ($suppliers->created_by == Auth::user()->id) {
            $suppliers->delete();

            return redirect()->route('supplier.index')->with('success', __('Deleted Successfully'));

        }else{
        
            return redirect()->back()->with('error', __('Delete record is not allowed if is not created by you!'));

        }
        
    }

    public function cloneSupplier(string $id)
    {
        //
        $supplierid = Supplier::findOrFail($id);
        $createdby = Auth::user()->id;
        $updatedby = Auth::user()->id;
        $createdat = Now();
        $updatedat = Now();
        $suppliername = $supplierid->name . '_' .'copy';
        $suppliervatnr = $supplierid->vatnr . '_' .'copy';
        $suppliercuinr = $supplierid->cuinr . '_' .'copy';
        $suppliercifnr = $supplierid->cifnr . '_' .'copy';

        //dd($nextId);

        DB::insert('INSERT INTO suppliers (name, vatnr, cuinr, cifnr, phone, email, country_id, city, zip, county, address, bank_name, bank_account, capital_stock, status, term, created_by, updated_by, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', array($suppliername, $suppliervatnr, $suppliercuinr, $suppliercifnr, $supplierid->phone, $supplierid->email, $supplierid->country_id, $supplierid->city, $supplierid->zip, $supplierid->county, $supplierid->address, $supplierid->bank_name, $supplierid->bank_account, $supplierid->capital_stock, $supplierid->status, $supplierid->term, $createdby, $updatedby, $createdat, $updatedat));

        return redirect()->back()->with('success', 'Clone executed with success!');
    }
}
