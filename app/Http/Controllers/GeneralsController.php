<?php

namespace App\Http\Controllers;

//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use App\Models\General;
use DB;
use Auth;

class GeneralsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $ids = DB::table('generals')->max('id');
        
        return redirect()->route('general.edit', [$ids]);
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
        $generals = General::findOrFail($id);
        // $token = getGeneralSetting('cron_secret_key', 'default_token_here');
        $token = General::first()->cron_secret_key;
        $command = "* * * * * wget -q -O- \"http://localhost/pms/localhost/run-cron?token={$token}\"";

        return view('general.edit', compact('generals', 'command'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $request = General::findOrFail($id);

        $request->appname = Request::get('appname'); 
        $request->license = Request::get('license');
        $request->cron_secret_key = Request::get('cron_secret_key');
        $request->cron_job_status = Request::get('cron_job_status');
        $request->imgheight = Request::get('imgheight'); 
        $request->imgwidth = Request::get('imgwidth');
        $request->showregpage = Request::get('showregpage');
        $request->sitepath = Request::get('sitepath');
        $request->showdoc = Request::get('showdoc'); 
        $request->showdescr = Request::get('showdescr');
        $request->googleanalytic = Request::get('googleanalytic');
        $request->googleanalyticstatus = Request::get('googleanalyticstatus');
        $request->menustylesheetshowstatus = Request::get('menustylesheetshowstatus');
        $request->updated_by = Auth::user()->id;

        //dd($request->license);

        $request->save();

        return redirect()->route('general.index')->with('success', 'The record was updated!');
    }

    public function showCronCommand()
    {
        // $token = getGeneralSetting('cron_secret_key', 'default_token_here');
        $token = General::first()->cron_secret_key;
        $command = "* * * * * wget -q -O- \"http://localhost/pms/localhost/run-cron?token={$token}\"";

        return view('general.edit', compact('command'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
