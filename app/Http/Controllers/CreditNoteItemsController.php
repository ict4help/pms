<?php

namespace App\Http\Controllers;

// use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use App\Models\CreditNoteItem;
use App\Models\IconIndexPage;
use App\Models\CreditNote;
use App\Models\Item;
use DB;
use Auth;

class CreditNoteItemsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $creditnoteitems = CreditNoteItem::orderBy('id', 'desc')->get();

        $icons = IconIndexPage::whereIn('iconcode', ['bi bi-binoculars','bi bi-pencil-square','bi bi-trash3-fill',])->pluck('iconcode', 'iconcode');
        $iconview   = $icons['bi bi-binoculars'];
        $iconedit   = $icons['bi bi-pencil-square'];
        $icondelete = $icons['bi bi-trash3-fill'];

        return view('creditnoteitem.index', compact('creditnoteitems', 'iconview', 'iconedit', 'icondelete'));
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
        $creditnoteitem = CreditNoteItem::findOrFail($id);

        return view('creditnoteitem.show', compact('creditnoteitem'));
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
        $creditnoteitem = CreditNoteItem::findOrFail($id);
        $creditnoteid = CreditNote::where('id', $creditnoteitem->creditnote_id)->value('id');

        if ($creditnoteitem->created_by == Auth::user()->id) {
            $creditnoteitem->delete();

            return redirect()->route('creditnote.edit', [$creditnoteid])->with('success', __('Deleted Successfully'));

        }else{
        
            return redirect()->back()->with('error', __('Delete record is not allowed if is not created by you!'));

        }
    }
}
