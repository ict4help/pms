<?php

namespace App\Http\Controllers;

//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Log;
use App\Models\Application;
use DB;
use Auth;

class ApplicationsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $applications = Application::orderBy('appposition', 'asc')->get();
        $iconview = DB::table('icons')->where('iconcode', 'bi bi-binoculars')->value('iconcode');
        $iconedit = DB::table('icons')->where('iconcode', 'bi bi-pencil-square')->value('iconcode');
        $icondelete = DB::table('icons')->where('iconcode', 'bi bi-trash3-fill')->value('iconcode');

        return view('application.index', compact('applications', 'iconview', 'iconedit', 'icondelete'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        //$applications = DB::table('applications')->orderBy('id', 'desc')->get();
        $applications = Application::where('haschild', 'YES')->orderBy('id', 'desc')->get();
        $lastposition = DB::table('applications')->orderBy('id', 'desc')->max('appposition');

        return view('application.create', compact('applications', 'lastposition'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        //Application::create($request->all());

        $request = new Application;

        $request->name = Request::get('name');        
        $request->status = Request::get('status');
        $request->haschild = Request::get('haschild');
        $request->appparent_id = Request::get('appparent_id');
        $request->approute = Request::get('approute');
        $request->apptable = Request::get('apptable');
        $request->appicon = Request::get('appicon');
        $request->appposition = Request::get('appposition');
        $request->task = Request::get('task');
        $request->created_by = Auth::user()->id;

        $request->save();

        return redirect()->route('application.index')->with('success', 'The record was saved!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $applications = Application::findOrFail($id);
        $apps = Application::where('haschild', 'YES')->orderBy('id', 'desc')->get();
        $lastposition = DB::table('applications')->orderBy('id', 'desc')->max('appposition');

        return view('application.show', compact('applications', 'apps', 'lastposition'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $applications = Application::findOrFail($id);
        $apps = Application::where('haschild', 'YES')->orderBy('id', 'desc')->get();
        $lastposition = DB::table('applications')->orderBy('id', 'desc')->max('appposition');

        return view('application.edit', compact('applications', 'apps', 'lastposition'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $request = Application::findOrFail($id);
        //dd($request->id);

        $request->name = Request::get('name');        
        $request->status = Request::get('status');
        $request->haschild = Request::get('haschild');
        $request->appparent_id = Request::get('appparent_id');
        //dd($request->appparent_id);
        $request->approute = Request::get('approute');
        $request->apptable = Request::get('apptable');
        $request->appicon = Request::get('appicon');
        $request->appposition = Request::get('appposition');
        $request->task = Request::get('task');
        $request->updated_by = Auth::user()->id;

        $request->save();

        return redirect()->route('application.index')->with('success', 'The record was updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $applications = Application::findOrFail($id);

        if ($applications->created_by == Auth::user()->id OR Auth::user()->role_id == '1') {
            $applications->delete();

        }else{
        
            return redirect()->back()->with('error', __('Delete record is not allowed if is not created by you!'));

        }

        return redirect()->route('application.index')->with('success', __('Deleted Successfully'));
    }

    /**
     * Display a listing of the resource.
     */
    public function adminIndex()
    {
        //
        $applications = Application::where('id', 'appparent_id')->orderBy('appposition', 'asc')->get();
        $iconview = DB::table('icons')->where('iconcode', 'bi bi-binoculars')->value('iconcode');
        $iconedit = DB::table('icons')->where('iconcode', 'bi bi-pencil-square')->value('iconcode');
        $icondelete = DB::table('icons')->where('iconcode', 'bi bi-trash3-fill')->value('iconcode');

        return view('application.admin', compact('applications', 'iconview', 'iconedit', 'icondelete'));
    }

    /**
     * Display a listing of the resource.
     */
    public function developIndex()
    {
        //
        $applications = Application::where('id', 'appparent_id')->orderBy('appposition', 'asc')->get();
        $iconview = DB::table('icons')->where('iconcode', 'bi bi-binoculars')->value('iconcode');
        $iconedit = DB::table('icons')->where('iconcode', 'bi bi-pencil-square')->value('iconcode');
        $icondelete = DB::table('icons')->where('iconcode', 'bi bi-trash3-fill')->value('iconcode');

        return view('application.develop', compact('applications', 'iconview', 'iconedit', 'icondelete'));
    }

    /**
     * Rearrange the menu possition items
     */
    public function reorder()
    {
        $data = Request::json()->all();

        // Log::info('Received reorder data:', $data);

        if (empty($data['order']) || !is_array($data['order'])) {
            Log::error('Invalid or empty order data');
            return response()->json(['status' => 'error', 'message' => 'Invalid or empty order data'], 400);
        }

        $offset = 1000; // for temporary position shifting

        DB::beginTransaction();

        try {
            // First pass: set temporary positions far away
            foreach ($data['order'] as $item) {
                if (!isset($item['id']) || !isset($item['appposition'])) {
                    Log::warning('Skipping invalid item:', $item);
                    continue;
                }
                $id = (int) $item['id'];
                $tempPosition = (int) $item['appposition'] + $offset;

                // Log::info("Updating id $id to temporary position $tempPosition");
                $updated = DB::table('applications')->where('id', $id)->update(['appposition' => $tempPosition]);

                if ($updated === 0) {
                    Log::warning("No rows updated for id $id on temporary position update");
                }
            }

            // Second pass: set final positions
            foreach ($data['order'] as $item) {
                if (!isset($item['id']) || !isset($item['appposition'])) {
                    continue;
                }
                $id = (int) $item['id'];
                $finalPosition = (int) $item['appposition'];

                // Log::info("Updating id $id to final position $finalPosition");
                $updated = DB::table('applications')->where('id', $id)->update(['appposition' => $finalPosition]);

                if ($updated === 0) {
                    Log::warning("No rows updated for id $id on final position update");
                }
            }

            DB::commit();

            Log::info('Reorder transaction committed successfully.');

            return response()->json(['status' => 'success']);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Reorder transaction failed:', ['error' => $e->getMessage()]);
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }
}
