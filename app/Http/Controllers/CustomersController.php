<?php

namespace App\Http\Controllers;

//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use App\Models\Customer;
use App\Models\IconIndexPage;
use App\Models\Contact;
use App\Models\Country;
use App\Models\Currency;
use App\Models\Tax;
use DB;
use Auth;

class CustomersController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $customers = Customer::orderBy('id', 'asc')->get();
        $icons = IconIndexPage::whereIn('iconcode', ['bi bi-binoculars','bi bi-pencil-square','bi bi-trash3-fill',])->pluck('iconcode', 'iconcode');
        $iconview   = $icons['bi bi-binoculars'];
        $iconedit   = $icons['bi bi-pencil-square'];
        $icondelete = $icons['bi bi-trash3-fill'];

        return view('customer.index', compact('customers', 'iconview', 'iconedit', 'icondelete'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $countries = Country::where('status', 'Active')->orderBy('id', 'asc')->get();
        $curencies = Currency::where('status', 'Active')->orderBy('id', 'asc')->get();

        return view('customer.create', compact('countries', 'curencies'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        Customer::create(Request::all());
        
        /*$request = new Customer;

        $request->name = Request::get('name');
        $request->vatnr = Request::get('vatnr');
        $request->cuinr = Request::get('cuinr');
        $request->cifnr = Request::get('cifnr');
        $request->phonenumber = Request::get('phonenumber');
        $request->email = Request::get('email');
        $request->country_id = Request::get('country_id');
        $request->city = Request::get('city');        
        $request->zip = Request::get('zip');        
        $request->county = Request::get('county');
        $request->address = Request::get('address');
        $request->bank_name = Request::get('bank_name');
        $request->bank_account = Request::get('bank_account');
        $request->website = Request::get('website');
        $request->status = Request::get('status');
        $request->billing_country = Request::get('billing_country');        
        $request->billing_county = Request::get('billing_county');
        $request->billing_address = Request::get('billing_address');
        $request->billing_city = Request::get('billing_city');
        $request->billing_zip = Request::get('billing_zip');        
        $request->longitude = Request::get('longitude');        
        $request->latitude = Request::get('latitude');
        $request->default_currency = Request::get('default_currency');
        $request->currency_position = Request::get('currency_position');
        $request->license_key = Request::get('license_key');
        $request->term = Request::get('term');
        $request->created_by = Auth::user()->id;

        $request->save();*/

        return redirect()->route('customer.index')->with('success', 'The record was saved!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $customer = Customer::findOrFail($id);
        $taxes = Tax::orderBy('id', 'desc')->get();
        $countries = Country::orderBy('id', 'desc')->get();
        $currencies = Currency::orderBy('id', 'desc')->get();

        return view('customer.show', compact('customer', 'taxes', 'countries', 'currencies'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $customer = Customer::findOrFail($id);
        $taxes = Tax::orderBy('id', 'desc')->get();
        $countries = Country::orderBy('id', 'desc')->get();
        $currencies = Currency::orderBy('id', 'desc')->get();

        return view('customer.edit', compact('customer', 'taxes', 'countries', 'currencies'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $request = Customer::findOrFail($id);
        $request->update(Request::all());
        // dd($request->country_id);

        /*$request->name = Request::get('name');        
        $request->vatnr = Request::get('vatnr');
        $request->cuinr = Request::get('cuinr');
        $request->cifnr = Request::get('cifnr');
        $request->phonenumber = Request::get('phonenumber');
        $request->email = Request::get('email');
        $request->country_id = Request::get('country_id');
        $request->city = Request::get('city');        
        $request->zip = Request::get('zip');        
        $request->county = Request::get('county');
        $request->address = Request::get('address');
        $request->bank_name = Request::get('bank_name');
        $request->bank_account = Request::get('bank_account');
        $request->website = Request::get('website');
        $request->status = Request::get('status');
        $request->billing_country = Request::get('billing_country');        
        $request->billing_county = Request::get('billing_county');
        $request->billing_address = Request::get('billing_address');
        $request->billing_city = Request::get('billing_city');
        $request->billing_zip = Request::get('billing_zip');        
        $request->longitude = Request::get('longitude');        
        $request->latitude = Request::get('latitude');
        $request->default_currency = Request::get('default_currency');
        $request->currency_position = Request::get('currency_position');
        $request->license_key = Request::get('license_key');
        $request->term = Request::get('term');
        $request->updated_by = Auth::user()->id;

        $request->save();*/

        return redirect()->route('customer.index')->with('success', 'The record was updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $customers = Customer::findOrFail($id);

        if ($customers->created_by == Auth::user()->id) {
            $customers->delete();

            return redirect()->route('customer.index')->with('success', __('Deleted Successfully'));

        }else{
        
            return redirect()->back()->with('error', __('Delete record is not allowed if is not created by you!'));

        }
        
    }

    public function cloneCustomer(string $id)
    {
        //
        $customerid = Customer::findOrFail($id);
        $createdby = Auth::user()->id;
        $updatedby = Auth::user()->id;
        $createdat = Now();
        $updatedat = Now();
        $custname = $customerid->name . '_' .'copy';
        $custvatnr = $customerid->vatnr . '_' .'copy';
        $custcuinr = $customerid->cuinr . '_' .'copy';
        $custcifnr = $customerid->cifnr . '_' .'copy';
        $custemail = $customerid->email . '_' .'copy';

        //dd($customerid);

        DB::insert('INSERT INTO customers (name, vatnr, cuinr, cifnr, phonenumber, email, country_id, city, zip, county, address, bank_name, bank_account, website, status, billing_country, billing_county, billing_address, billing_city, billing_zip, longitude, latitude, default_currency, currency_position, license_key, term, created_by, updated_by, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', array($custname, $custvatnr, $custcuinr, $custcifnr, $customerid->phonenumber, $custemail, $customerid->country_id, $customerid->city, $customerid->zip, $customerid->county, $customerid->address, $customerid->bank_name, $customerid->bank_account, $customerid->website, $customerid->status, $customerid->billing_country, $customerid->billing_county, $customerid->billing_address, $customerid->billing_city, $customerid->billing_zip, $customerid->longitude, $customerid->latitude, $customerid->default_currency, $customerid->currency_position, $customerid->license_key, $customerid->term, $createdby, $updatedby, $createdat, $updatedat));

        return redirect()->back()->with('success', 'Clone executed with success!');
    }
}
