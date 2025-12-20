<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UserAction;
use App\Models\IconIndexPage;
use DB;
use Auth;

class UserActionsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        // $useractions = UserAction::all();
        $useractions = UserAction::orderBy('id', 'desc')->get();
        
        $icons = IconIndexPage::whereIn('iconcode', ['bi bi-binoculars','bi bi-pencil-square','bi bi-trash3-fill',])->pluck('iconcode', 'iconcode');
        $iconview   = $icons['bi bi-binoculars'];
        $iconedit   = $icons['bi bi-pencil-square'];
        $icondelete = $icons['bi bi-trash3-fill'];

        return view('useraction.index', compact('useractions', 'iconview', 'iconedit', 'icondelete'));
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

    public function DeleteAll()
    {
        //
        if (Auth::user()->role_id == '1') {
            DB::table('user_actions')->delete();
            return redirect()->back()->with('success', __('Records Deleted'));
        }else{        
            return redirect()->back()->with('error', __('Delete record is not allowed if you are not SuperAdmin!'));
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
        $user_actions = UserAction::findOrFail($id);

        if (Auth::user()->role_id == '1') {
            $user_actions->delete();

            return redirect()->route('useraction.index')->with('success', __('Record Deleted'));
            
        }else{
            
            return redirect()->back()->with('error', __('Delete record is not allowed if you are not SuperAdmin!'));            
        }
        
    }

    /**
     * Delete all selected Role at once.
     *
     * @param Request $request
     */
    public function massDestroy(Request $request)
    {
        /*if ($request->input('ids')) {
            $entries = UserAction::whereIn('id', $request->input('ids'))->get();

            foreach ($entries as $entry) {
                $entry->delete();
            }
        }*/
    }
}
