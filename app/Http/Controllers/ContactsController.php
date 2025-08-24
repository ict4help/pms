<?php

namespace App\Http\Controllers;

//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use App\Models\Customer;
use App\Models\Contact;
use DB;
use Auth;

class ContactsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $contacts = Contact::orderBy('id', 'asc')->get();
        $iconview = DB::table('icons')->where('iconcode', 'bi bi-binoculars')->value('iconcode');
        $iconedit = DB::table('icons')->where('iconcode', 'bi bi-pencil-square')->value('iconcode');
        $icondelete = DB::table('icons')->where('iconcode', 'bi bi-trash3-fill')->value('iconcode');

        return view('contact.index', compact('contacts', 'iconview', 'iconedit', 'icondelete'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $contacts = Contact::where('status', 'Active')->orderBy('id', 'desc')->get();
        $customers = Customer::orderBy('id', 'desc')->get();

        return view('contact.create', compact('contacts', 'customers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request = new Contact;

        $customer_id = Request::get('customer_id');
        if ($customer_id) {
            $request->customer_id = Request::get('customer_id');
        }else {
            $request->customer_id = '0';
        }        
        $request->title = Request::get('title');
        $request->firstname = Request::get('firstname');
        $request->lastname = Request::get('lastname');
        $request->email = Request::get('email');
        $request->phonenumber = Request::get('phonenumber');
        $request->status = Request::get('status');
        $request->created_by = Auth::user()->id;

        $request->save();

        return redirect()->route('contact.index')->with('success', 'The record was saved!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $contacts = Contact::findOrFail($id);
        $customers = Customer::orderBy('id', 'desc')->get();

        return view('contact.show', compact('contacts', 'customers'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $contacts = Contact::findOrFail($id);
        $customers = Customer::orderBy('id', 'desc')->get();

        return view('contact.edit', compact('contacts', 'customers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $request = Contact::findOrFail($id);

        $customer_id = Request::get('customer_id');
        //dd($customer_id);
        if ($customer_id) {
            $request->customer_id = Request::get('customer_id');
        }else {
            $request->customer_id = '0';
        }
        $request->title = Request::get('title');
        $request->firstname = Request::get('firstname');
        $request->lastname = Request::get('lastname');
        $request->email = Request::get('email');
        $request->phonenumber = Request::get('phonenumber');
        $request->status = Request::get('status');
        $request->updated_by = Auth::user()->id;

        $request->save();

        return redirect()->route('contact.index')->with('success', 'The record was updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $contacts = Contact::findOrFail($id);

        if ($contacts->created_by == Auth::user()->id OR Auth::user()->role_id == '1') {
            $contacts->delete();

        }else{
        
            return redirect()->back()->with('error', __('Delete record is not allowed if is not created by you!'));

        }

        return redirect()->route('contact.index')->with('success', __('Deleted Successfully'));
    }
}
