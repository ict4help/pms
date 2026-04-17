<?php

namespace App\Http\Controllers;

//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use App\Models\Country;
use App\Models\IconIndexPage;
use DB;
use Auth;

class CountriesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $countries = Country::orderBy('id', 'asc')->get();
        $icons = IconIndexPage::whereIn('iconcode', ['bi bi-binoculars','bi bi-pencil-square','bi bi-trash3-fill',])->pluck('iconcode', 'iconcode');
        $iconview   = $icons['bi bi-binoculars'];
        $iconedit   = $icons['bi bi-pencil-square'];
        $icondelete = $icons['bi bi-trash3-fill'];

        return view('country.index', compact('countries', 'iconview', 'iconedit', 'icondelete'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('country.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request = new Country;

        $request->countrycodeshort = Request::get('countrycodeshort');        
        $request->countrycodelong = Request::get('countrycodelong');
        $request->shortname = Request::get('shortname');        
        $request->longname = Request::get('longname');
        $request->codecaen = Request::get('codecaen');        
        $request->phonecode = Request::get('phonecode');
        $request->urlsuffix = Request::get('urlsuffix');
        $request->status = Request::get('status');
        $request->created_by = Auth::user()->id;

        $request->save();

        return redirect()->route('country.index')->with('success', 'The record was saved!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $country = Country::findOrFail($id);

        return view('country.show', compact('country'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $country = Country::findOrFail($id);

        return view('country.edit', compact('country'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $request = Country::findOrFail($id);

        $request->countrycodeshort = Request::get('countrycodeshort');        
        $request->countrycodelong = Request::get('countrycodelong');
        $request->shortname = Request::get('shortname');        
        $request->longname = Request::get('longname');
        $request->codecaen = Request::get('codecaen');        
        $request->phonecode = Request::get('phonecode');
        $request->urlsuffix = Request::get('urlsuffix');
        $request->status = Request::get('status');
        $request->updated_by = Auth::user()->id;

        $request->save();

        return redirect()->route('country.index')->with('success', 'The record was updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $countries = Country::findOrFail($id);

        if (Auth::user()->role_id == '1') {
            $countries->delete();

            return redirect()->route('country.index')->with('success', __('Deleted Successfully'));

        }else{
        
            return redirect()->back()->with('error', __('Delete record is not allowed if you are not SuperAdmin!'));

        }
        
    }
}
