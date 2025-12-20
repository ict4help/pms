<?php

namespace App\Http\Controllers;

//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use App\Models\Invoice;
use App\Models\IconIndexPage;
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
        $icons = IconIndexPage::whereIn('iconcode', ['bi bi-binoculars','bi bi-pencil-square','bi bi-trash3-fill',])->pluck('iconcode', 'iconcode');
        $iconview   = $icons['bi bi-binoculars'];
        $iconedit   = $icons['bi bi-pencil-square'];
        $icondelete = $icons['bi bi-trash3-fill'];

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
    }
}
