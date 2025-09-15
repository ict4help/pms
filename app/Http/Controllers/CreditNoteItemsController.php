<?php

namespace App\Http\Controllers;

// use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use App\Models\CreditNoteItem;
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
        $creditnoteitem = CreditNoteItem::findOrFail($id);
        $creditnote = CreditNote::findOrFail($creditnoteitem->creditnote_id);

        if ($creditnoteitem->created_by == Auth::user()->id || Auth::user()->role_id == '1') {            
            $creditnoteitem->delete();

            // Check if other items still exist for this credit note
            $remainingItems = CreditNoteItem::where('creditnote_id', $creditnote->id)->count();

            if ($remainingItems > 0) {
                $creditnote->status = 'Open';
                $creditnote->save();
            }

            return redirect()->back()->with('success', __('Deleted Successfully!'));

        } else {
            return redirect()->back()->with('error', __('Delete record is not allowed if it was not created by you!'));
        }
    }
}
