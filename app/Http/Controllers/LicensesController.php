<?php

namespace App\Http\Controllers;

/*Illuminate\Http\Request is the actual request object.
Illuminate\Support\Facades\Request is a facade, which is useful outside controllers (e.g., in views, helpers, or static contexts), but not when you already have $request.*/
use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Request;
use App\Models\License;
use DB;
use Auth;

class LicensesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $licenses = License::orderBy('id', 'desc')->get();
        $iconview = DB::table('icons')->where('iconcode', 'bi bi-binoculars')->value('iconcode');
        $iconedit = DB::table('icons')->where('iconcode', 'bi bi-pencil-square')->value('iconcode');
        $icondelete = DB::table('icons')->where('iconcode', 'bi bi-trash3-fill')->value('iconcode');

        return view('license.index', compact('licenses', 'iconview', 'iconedit', 'icondelete'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //

        return view('license.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $license = new License;

        $license->license_key = $request->input('license_key');
        $license->app_version = $request->input('app_version');
        $license->domain = $request->input('domain');
        $license->client = $request->input('client');
        $license->status = $request->input('status');
        $license->end_date = $request->input('end_date');
        $license->created_by = Auth::user()->id;

        $license->save();

        return redirect()->route('license.index')->with('success', 'The record was saved!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $license = License::findOrFail($id);

        return view('license.show', compact('license'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $license = License::findOrFail($id);

        return view('license.edit', compact('license'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $license = License::findOrFail($id);

        $license->license_key = $request->input('license_key');
        $license->app_version = $request->input('app_version');
        $license->domain = $request->input('domain');
        $license->client = $request->input('client');
        $license->status = $request->input('status');
        $license->end_date = $request->input('end_date');
        $license->updated_by = Auth::user()->id;

        $license->save();

        return redirect()->route('license.index')->with('success', 'The record was updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $license = License::findOrFail($id);

        if ($license->created_by == Auth::user()->id OR Auth::user()->role_id == '1') {
            $license->delete();

        }else{
        
            return redirect()->back()->with('error', __('Delete record is not allowed if is not created by you!'));

        }

        return redirect()->route('license.index')->with('success', __('Deleted Successfully'));
    }

        // We check the license compatibility with the Client app
    public function verifyLicense(Request $request)
    {
        \Log::debug('HIT LICENSE SERVER');

        $request->validate([
            'license_key' => 'required|string',
            // 'domain' => 'required|string',
        ]);

        // Checking the license on localhost with both sites on the same server will give error (Base table or view not found: 1146 Table 'serviceauto.licenses' doesn't exist) - So, test it on external server
        $licenseKey = $request->input('license_key');
        $license = License::where('license_key', $licenseKey)->first();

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
            \Log::debug('License is inactive.');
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

    // We check the availability with the Client application version
    public function verifyAppVersion(Request $request)
    {
        \Log::debug('HIT Version SERVER');
        $request->validate([
            'app_version' => 'required|string',
            'license_key' => 'required|string',
        ]);

        $clientVersion = $request->input('app_version');
        $clientLicenseKey = $request->input('license_key');

        // \Log::debug('clientLicenseKey: ' . $clientLicenseKey);

        // Step 1: Verify license
        $license = License::where('license_key', $clientLicenseKey)->first();

        if (!$license->license_key) {
            \Log::debug('Invalid License Key');
            return response()->json([
                'update_available' => false,
                'licensed' => false,
                'message' => 'Invalid license.',
            ]);            
        }

        if ($license->status != 'Active') {
            \Log::debug('Inactive License Key');
            return response()->json([
                'update_available' => false,
                'licensed' => false,
                'message' => 'Inactive license.',
            ]);            
        }

        if (!$license->app_version) {
            \Log::debug('No App Version Found');
            return response()->json([
                'update_available' => false,
                'licensed' => false,
                'message' => 'No app version.',
            ]);            
        }

        // Step 2: Compare version
        $latestVersion = $license->app_version;
        $updateAvailable = version_compare($clientVersion, $latestVersion, '<');

        \Log::debug('Client License: ' . $clientLicenseKey);
        \Log::debug('Client Update Version: ' . $clientVersion);
        \Log::debug('Client License on Server: ' . $license->license_key);
        \Log::debug('Server Latest Update Version: ' . $latestVersion);

        \Log::debug('Incoming app_version request', [
            'license_key' => $clientLicenseKey,
            'client_version' => $clientVersion,
            'license_found' => $license !== null,
            'license_status' => $license?->status,
        ]);
        \Log::debug('______________________________');

        return response()->json([
            'licensed' => true,
            'client_version' => $clientVersion,
            'latest_version' => $latestVersion,
            'update_available' => $updateAvailable,
        ]);
    }

    public function copyLicense($id)
    {
        // Find the license
        $license = License::findOrFail($id);

        // Create a duplicate
        $maxid = License::orderBy('id', 'desc')->max('id');
        $licensekey = $license->license_key . '_copied' . $maxid;
        $domain = $license->domain . '_copied' . $maxid;
        $client = $license->client . '_copied' . $maxid;
        $created_by = auth()->id();
        $updated_by = auth()->id();

        License::create([
            'license_key' => $licensekey,
            'app_version' => $license->app_version,
            'domain' => $domain,
            'client' => $client,            
            'status' => $license->status,
            'end_date' => $license->end_date,          
            'created_by' => $created_by,
            'updated_by' => $updated_by,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('license.index')->with('success', __('Record Copied!'));
    }
}
