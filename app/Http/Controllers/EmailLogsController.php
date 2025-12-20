<?php

namespace App\Http\Controllers;

//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use App\Models\EmailLog;
use App\Models\IconIndexPage;
use App\Models\General;
use DB;
use Auth;

class EmailLogsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        if (Auth::user()->role_id == '1') {
            $emaillogs = EmailLog::orderBy('id', 'desc')->get();
        }else{
            $emaillogs = EmailLog::where('created_by', Auth()->user()->id)->orderBy('id', 'desc')->get();
        }

        $icons = IconIndexPage::whereIn('iconcode', ['bi bi-binoculars','bi bi-pencil-square','bi bi-trash3-fill',])->pluck('iconcode', 'iconcode');
        $iconview   = $icons['bi bi-binoculars'];
        $iconedit   = $icons['bi bi-pencil-square'];
        $icondelete = $icons['bi bi-trash3-fill'];

        return view('email.index', compact('emaillogs', 'iconview', 'iconedit', 'icondelete'));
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
            DB::table('email_logs')->delete();
            return redirect()->back()->with('success', __('Records Deleted'));
        }else{
            DB::table('email_logs')->where('created_by', Auth()->user()->id)->delete();
            return redirect()->back()->with('success', __('Records Deleted'));
        }        
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $emaillog = EmailLog::findOrFail($id);

        if ($emaillog->created_by == Auth::user()->id OR Auth::user()->role_id == '1') {
            $emaillog->delete();
            return redirect()->route('emaillog.index')->with('success', __('Record Deleted'));
        }else{        
            return redirect()->back()->with('error', __('Delete record is not allowed if is not created by you!'));
        }
    }
}
