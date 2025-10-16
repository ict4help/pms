<?php

namespace App\Http\Controllers;

//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use App\Models\Contract;
use App\Models\ContractType;
use App\Models\Customer;
use DB;
use Auth;

class ContractsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $contracts = Contract::orderBy('id', 'asc')->get();
        $contracts_Active  = Contract::where('status', 'Active')->orderBy('id', 'asc')->count();
        $contracts_Inactive  = Contract::where('status', 'Inactive')->orderBy('id', 'asc')->count();
        $iconview = DB::table('icons')->where('iconcode', 'bi bi-binoculars')->value('iconcode');
        $iconedit = DB::table('icons')->where('iconcode', 'bi bi-pencil-square')->value('iconcode');
        $icondelete = DB::table('icons')->where('iconcode', 'bi bi-trash3-fill')->value('iconcode');

        return view('contract.index', compact('contracts', 'contracts_Active', 'contracts_Inactive', 'iconview', 'iconedit', 'icondelete'));
    }

    /**
     * Display a listing of the resource by selection.
     */
    public function indexSelection(Request $request)
    {
        //
        $contracts_Selection = Request::get('selection');
        $contracts = Contract::where('status', $contracts_Selection)->orderBy('id', 'asc')->get();
        //$contracts = Contract::orderBy('id', 'asc')->get();
        $contracts_Active  = Contract::where('status', 'Active')->orderBy('id', 'asc')->count();
        $contracts_Inactive  = Contract::where('status', 'Inactive')->orderBy('id', 'asc')->count();
        $iconview = DB::table('icons')->where('iconcode', 'bi bi-binoculars')->value('iconcode');
        $iconedit = DB::table('icons')->where('iconcode', 'bi bi-pencil-square')->value('iconcode');
        $icondelete = DB::table('icons')->where('iconcode', 'bi bi-trash3-fill')->value('iconcode');

        return view('contract.index', compact('contracts', 'contracts_Active', 'contracts_Inactive', 'iconview', 'iconedit', 'icondelete'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $customers = Customer::where('status', 'Active')->orderBy('id', 'desc')->get();
        $ctypes = ContractType::where('status', 'Active')->orderBy('id', 'desc')->get();

        return view('contract.create', compact('customers', 'ctypes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request = new Contract;

        $request->customer_id = Request::get('customer_id');        
        $request->subject = Request::get('subject');
        $request->cvalue = Request::get('cvalue');        
        $request->ctype = Request::get('ctype');
        $request->start_date = Request::get('start_date') .' ' . '00:00:00'; //we use time for calendar
        $request->end_date = Request::get('end_date') .' ' . '23:59:59';
        $request->description = Request::get('description');
        $request->status = Request::get('status');
        $request->created_by = Auth::user()->id;

        $request->save();

        return redirect()->route('contract.index')->with('success', 'The record was saved!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $contracts = Contract::findOrFail($id);
        $customers = Customer::orderBy('id', 'desc')->get();
        $ctypes = ContractType::orderBy('id', 'desc')->get();

        return view('contract.show', compact('contracts', 'customers', 'ctypes'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $contracts = Contract::findOrFail($id);
        $customers = Customer::orderBy('id', 'desc')->get();
        $ctypes = ContractType::orderBy('id', 'desc')->get();

        return view('contract.edit', compact('contracts', 'customers', 'ctypes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $request = Contract::findOrFail($id);

        $request->customer_id = Request::get('customer_id');        
        $request->subject = Request::get('subject');
        $request->cvalue = Request::get('cvalue');        
        $request->ctype = Request::get('ctype');
        $request->start_date = Request::get('start_date') .' ' . '00:00:00';
        $request->end_date = Request::get('end_date') .' ' . '23:59:59';
        $request->description = Request::get('description');
        $request->status = Request::get('status');
        $request->updated_by = Auth::user()->id;

        $request->save();

        return redirect()->route('contract.index')->with('success', 'The record was updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $contracts = Contract::findOrFail($id);

        if ($contracts->created_by == Auth::user()->id OR Auth::user()->role_id == '1') {
            $contracts->delete();

            return redirect()->route('contract.index')->with('success', __('Deleted Successfully'));

        }else{
        
            return redirect()->back()->with('error', __('Delete record is not allowed if is not created by you!'));

        }
    }
}
