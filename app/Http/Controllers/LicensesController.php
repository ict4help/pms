<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\License;
use DB;
use Auth;

class LicensesController extends Controller
{
    public function verifyLicense(Request $request)
    {
        // \Log::debug('HIT LICENSE SERVER');

        $request->validate([
            'license_key' => 'required|string',
            // 'domain' => 'required|string',
        ]);

        $license = License::where('license_key', $request->license_key)->first();

        if (!$license) {
            return response()->json([
                'status' => 'Inactive',
                'valid' => false,
                'message' => 'License not found.',
            ], 404);
        }

        // Normalize domains for comparison - maybe the client sends localhost instead http://localhost
        // $licenseDomain = rtrim(strtolower(parse_url($license->domain, PHP_URL_HOST) ?? $license->domain), '/');
        // $requestDomain = rtrim(strtolower(parse_url($request->domain, PHP_URL_HOST) ?? $request->domain), '/');
        /*if ($license->domain !== $request->domain) {
            return response()->json([
                'status' => 'Inactive',
                'valid' => false,
                'message' => 'Domain mismatch.',
            ], 403);
        }*/

        if ($license->status !== 'Active') {
            return response()->json([
                'status' => 'Inactive',
                'valid' => false,
                'message' => 'License is inactive.',
            ], 200); // 200 because it’s a valid response with inactive license
        }

        return response()->json([
            'status' => 'Active',
            'valid' => true,
            'license_key' => $license->license_key,
            'end_date' => $license->end_date,
        ]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $licenses = License::orderBy('id', 'asc')->get();
        $iconview = DB::table('icons')->value('icon_view');
        $iconedit = DB::table('icons')->value('icon_edit');
        $icondelete = DB::table('icons')->value('icon_delete');

        return view('license.index', compact('licenses', 'iconview', 'iconedit', 'icondelete'));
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
}
