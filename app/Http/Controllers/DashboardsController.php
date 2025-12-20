<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\DashboardService;
use App\Services\IconService;
use App\Models\IconIndexPage;
use App\Models\Dashboard;
use App\Models\User;
use App\Models\Application;
use App\Models\Customer;
use App\Models\Contact;
use App\Models\Country;
use App\Models\Currency;
use App\Models\Tax;
use App\Models\Project;
use App\Models\Task;
use App\Models\Invoice;
use App\Models\ToDo;
use App\Models\Permission;
use DB;
use Auth;

class DashboardsController extends Controller
{
    protected $dashboardService;

    public function __construct(DashboardService $dashboardService)
    {
        $this->dashboardService = $dashboardService;
    }

    /**
     * Display a listing of the resource.
     */

    public function index()
    {
        $stats = $this->dashboardService->getAllStats();
        $projectsByStage = $this->dashboardService->getProjectsByStage();

        // Pass charts as a separate variable
        $charts = $stats['charts'];

        // dd($stats['applications']['titleapp']);
        // dd($stats);

        return view('dashboard.index', array_merge($stats, compact('charts', 'projectsByStage')));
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
        //
    }

    // Countdown
    public function showCountdown()
    {
        $targetDate = '2024-12-25 00:00:00'; // Set your target date here
        return view('countdown', compact('targetDate'));
    }

    public function updateProjectStage(Request $request)
    {
        $request->validate([
            'project_id' => 'required|integer',
            'stage' => 'required|string'
        ]);

        Project::where('id', $request->project_id)
            ->update(['stage' => $request->stage]);

        return response()->json(['success' => true]);
    }

}
