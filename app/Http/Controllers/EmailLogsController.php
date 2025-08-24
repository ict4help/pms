<?php

namespace App\Http\Controllers;

//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use App\Models\EmailLog;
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
        $emaillogs = EmailLog::orderBy('id', 'desc')->get();
        $cronsecretkey = General::orderBy('id', 'desc')->value('cron_secret_key');
        $cronjobstatus = General::orderBy('id', 'desc')->value('cron_job_status');

        $iconview = DB::table('icons')->where('iconcode', 'bi bi-binoculars')->value('iconcode');
        $iconedit = DB::table('icons')->where('iconcode', 'bi bi-pencil-square')->value('iconcode');
        $icondelete = DB::table('icons')->where('iconcode', 'bi bi-trash3-fill')->value('iconcode');

        return view('email.index', compact('emaillogs', 'cronsecretkey', 'cronjobstatus', 'iconview', 'iconedit', 'icondelete'));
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
        DB::table('email_logs')->delete();

        return redirect()->back()->with('success', __('Records Deleted'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $emaillogs = EmailLog::findOrFail($id);
        $emaillogs->delete();

        return redirect()->route('emaillog.index')->with('success', __('Record Deleted'));
    }
}
