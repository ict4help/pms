<?php

namespace App\Http\Controllers;

//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use App\Models\Company;
use App\Models\IconIndexPage;
use App\Models\Contact;
use App\Models\Country;
use App\Models\Currency;
use App\Models\Tax;
use DB;
use Auth;

class CompaniesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $companies = Company::orderBy('id', 'asc')->get();
        $icons = IconIndexPage::whereIn('iconcode', ['bi bi-binoculars','bi bi-pencil-square','bi bi-trash3-fill',])->pluck('iconcode', 'iconcode');
        $iconview   = $icons['bi bi-binoculars'];
        $iconedit   = $icons['bi bi-pencil-square'];
        $icondelete = $icons['bi bi-trash3-fill'];

        return view('company.index', compact('companies', 'iconview', 'iconedit', 'icondelete'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $companies = Company::where('status', 'Active')->orderBy('id', 'desc')->get();
        $countries = Country::where('status', 'Active')->orderBy('id', 'desc')->get();
        $curencies = Currency::where('status', 'Active')->orderBy('id', 'desc')->get();

        return view('company.create', compact('companies', 'countries', 'curencies'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request = new Company;

        $request->name = Request::get('name');
        $request->vatnr = Request::get('vatnr');
        $request->cuinr = Request::get('cuinr');
        $request->cifnr = Request::get('cifnr');
        $request->phonenumber = Request::get('phonenumber');
        $request->country_id = Request::get('country_id');
        $request->city = Request::get('city');        
        $request->zip = Request::get('zip');   
        $request->email = Request::get('email');     
        $request->county = Request::get('county');
        $request->address = Request::get('address');
        $request->bank_name = Request::get('bank_name');
        $request->bank_account = Request::get('bank_account');
        $request->website = Request::get('website');
        $request->default_currency = Request::get('default_currency');
        $request->status = Request::get('status');
        $request->note = Request::get('note');
        $request->term = Request::get('term');
        $request->created_by = Auth::user()->id;

        $request->save();

        return redirect()->route('company.index')->with('success', 'The record was saved!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $companies = Company::findOrFail($id);
        $taxes = Tax::orderBy('id', 'desc')->get();
        $countries = Country::orderBy('id', 'desc')->get();
        $curencies = Currency::orderBy('id', 'desc')->get();

        return view('company.show', compact('companies', 'taxes', 'countries', 'curencies'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $companies = Company::findOrFail($id);
        $taxes = Tax::orderBy('id', 'desc')->get();
        $countries = Country::orderBy('id', 'desc')->get();
        $curencies = Currency::orderBy('id', 'desc')->get();

        return view('company.edit', compact('companies', 'taxes', 'countries', 'curencies'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $request = Company::findOrFail($id);

        $request->name = Request::get('name');
        $request->vatnr = Request::get('vatnr');
        $request->cuinr = Request::get('cuinr');
        $request->cifnr = Request::get('cifnr');
        $request->phonenumber = Request::get('phonenumber');
        $request->country_id = Request::get('country_id');
        $request->city = Request::get('city');        
        $request->zip = Request::get('zip');
        $request->email = Request::get('email');    
        $request->county = Request::get('county');
        $request->address = Request::get('address');
        $request->bank_name = Request::get('bank_name');
        $request->bank_account = Request::get('bank_account');
        $request->website = Request::get('website');
        $request->default_currency = Request::get('default_currency');
        $request->status = Request::get('status');
        $request->note = Request::get('note');
        $request->term = Request::get('term');
        $request->updated_by = Auth::user()->id;

        $request->save();

        return redirect()->route('company.index')->with('success', 'The record was updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $companies = Company::findOrFail($id);

        if ($companies->created_by == Auth::user()->id) {
            $companies->delete();

            return redirect()->route('company.index')->with('success', __('Deleted Successfully'));

        }else{
        
            return redirect()->back()->with('error', __('Delete record is not allowed if is not created by you!'));

        }
    }
}
