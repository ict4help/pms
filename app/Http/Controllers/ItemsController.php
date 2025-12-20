<?php

namespace App\Http\Controllers;

//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use App\Models\Item;
use App\Models\IconIndexPage;
use App\Models\Tax;
use App\Models\Unit;
use App\Models\Group;
use App\Models\ItemLocation;
use DB;
use Auth;

class ItemsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $items = Item::orderBy('id', 'asc')->get();
        $icons = IconIndexPage::whereIn('iconcode', ['bi bi-binoculars','bi bi-pencil-square','bi bi-trash3-fill',])->pluck('iconcode', 'iconcode');
        $iconview   = $icons['bi bi-binoculars'];
        $iconedit   = $icons['bi bi-pencil-square'];
        $icondelete = $icons['bi bi-trash3-fill'];

        return view('item.index', compact('items', 'iconview', 'iconedit', 'icondelete'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $taxes = Tax::where('status', 'Active')->orderBy('id', 'desc')->get();
        $units = Unit::where('status', 'Active')->orderBy('id', 'desc')->get();
        $groups = Group::where('status', 'Active')->orderBy('id', 'desc')->get();
        $itemlocations = ItemLocation::where('status', 'Active')->orderBy('id', 'desc')->get();

        return view('item.create', compact('taxes', 'units', 'groups', 'itemlocations'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request = new Item;

        $request->item_name = Request::get('item_name');
        $request->item_code = Request::get('item_code');
        $request->item_description = Request::get('item_description');
        $request->tax_id = Request::get('tax_id');
        $request->price = Request::get('price');
        $request->unit_id = Request::get('unit_id');        
        $request->group_id = Request::get('group_id');
        $request->location_id = Request::get('location_id');
        $request->status = Request::get('status');        
        $request->created_by = Auth::user()->id;

        $request->save();

        return redirect()->route('item.index')->with('success', 'The record was saved!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $items = Item::findOrFail($id);
        $taxes = Tax::where('status', 'Active')->orderBy('id', 'desc')->get();
        $units = Unit::where('status', 'Active')->orderBy('id', 'desc')->get();
        $groups = Group::where('status', 'Active')->orderBy('id', 'desc')->get();
        $itemlocations = ItemLocation::where('status', 'Active')->orderBy('id', 'desc')->get();

        return view('item.show', compact('items', 'taxes', 'units', 'groups', 'itemlocations'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $items = Item::findOrFail($id);
        $taxes = Tax::where('status', 'Active')->orderBy('id', 'desc')->get();
        $units = Unit::where('status', 'Active')->orderBy('id', 'desc')->get();
        $groups = Group::where('status', 'Active')->orderBy('id', 'desc')->get();
        $itemlocations = ItemLocation::where('status', 'Active')->orderBy('id', 'desc')->get();

        return view('item.edit', compact('items', 'taxes', 'units', 'groups', 'itemlocations'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $request = Item::findOrFail($id);

        $request->item_name = Request::get('item_name');
        $request->item_code = Request::get('item_code');
        $request->item_description = Request::get('item_description');
        $request->tax_id = Request::get('tax_id');
        $request->price = Request::get('price');
        $request->unit_id = Request::get('unit_id');        
        $request->group_id = Request::get('group_id');
        $request->location_id = Request::get('location_id');
        $request->status = Request::get('status');         
        $request->updated_by = Auth::user()->id;

        $request->save();

        return redirect()->route('item.index')->with('success', 'The record was updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $item = Item::findOrFail($id);

        if ($item->created_by != Auth::user()->id) {
            return redirect()->back()->with('error', __('Delete record is not allowed if is not created by you!'));
        }else{
            $item->delete();

            return redirect()->route('item.index')->with('success', __('Deleted Successfully'));
        }
        
    }

    public function cloneItem(string $id)
    {
        //
        $itemid = Item::findOrFail($id);
        $createdby = Auth::user()->id;
        $updatedby = Auth::user()->id;
        $createdat = Now();
        $updatedat = Now();
        $itemname = $itemid->item_name . '_' .'copy';
        $itemcode = $itemid->item_code . '_' .'copy';

        //dd($nextId);

        DB::insert('INSERT INTO items (item_name, item_code, item_description, tax_id, price, unit_id, group_id, location_id, status, created_by, updated_by, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', array($itemname, $itemcode, $itemid->item_description, $itemid->tax_id, $itemid->price, $itemid->unit_id, $itemid->group_id, $itemid->location_id, $itemid->status, $createdby, $updatedby, $createdat, $updatedat));

        return redirect()->back()->with('success', 'Clone executed with success!');
    }

        /**
     * Store a newly created resource in storage.
     */
    public function itemUnitStore(Request $request)
    {
        //
        $unitname = Request::get('unitname');
        $status = Request::get('status');
        $createdby = Auth::user()->id;

        Unit::orderBy('id', 'desc')->insert(['unitname' => $unitname, 'status' => $status, 'created_by' => $createdby]);

        return back();
    }

        /**
     * Store a newly created resource in storage.
     */
    public function itemGroupStore(Request $request)
    {
        //
        $groupname = Request::get('group_name');
        $status = Request::get('status');
        $createdby = Auth::user()->id;

        Group::orderBy('id', 'desc')->insert(['group_name' => $groupname, 'status' => $status, 'created_by' => $createdby]);

        return back();
    }

        /**
     * Store a newly created resource in storage.
     */
    public function itemLocationStore(Request $request)
    {
        //
        $itemlocationname = Request::get('itemlocation_name');
        $status = Request::get('status');
        $createdby = Auth::user()->id;

        ItemLocation::orderBy('id', 'desc')->insert(['itemlocation_name' => $itemlocationname, 'status' => $status, 'created_by' => $createdby]);

        return back();
    }
}
