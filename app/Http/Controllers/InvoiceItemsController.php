<?php

namespace App\Http\Controllers;

//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Item;
use DB;
use Auth;

class InvoiceItemsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $invoiceitems = InvoiceItem::orderBy('id', 'desc')->get();
        $iconview = DB::table('icons')->value('icon_view');
        $iconedit = DB::table('icons')->value('icon_edit');
        $icondelete = DB::table('icons')->value('icon_delete');

        return view('invoiceitem.index', compact('invoiceitems', 'iconview', 'iconedit', 'icondelete'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $invoiceitems = InvoiceItem::findOrFail($id);

        return view('invoiceitem.show', compact('invoiceitems'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $invoiceitems = InvoiceItem::findOrFail($id);

        if ($invoiceitems->created_by == Auth::user()->id OR Auth::user()->role_id == '1') {
            $invoiceitems->delete();

        }else{
        
            return redirect()->back()->with('error', __('Delete record is not allowed if is not created by you!'));

        }

        return redirect()->route('invoiceitem.index')->with('success', __('Deleted Successfully'));
        
    }
}
