<?php

namespace Modules\License\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;
use Modules\License\Models\LicenseApp;
use DB;
use Auth;

class LicenseAppController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $licenseapps = LicenseApp::orderBy('id', 'desc')->get();
        $iconview = DB::table('icons')->where('iconcode', 'bi bi-binoculars')->value('iconcode');
        $iconedit = DB::table('icons')->where('iconcode', 'bi bi-pencil-square')->value('iconcode');
        $icondelete = DB::table('icons')->where('iconcode', 'bi bi-trash3-fill')->value('iconcode');

        return view('license::licenseapp.index', compact('licenseapps', 'iconview', 'iconedit', 'icondelete'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('license::licenseapp.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) 
    {
        $licenseapp = new LicenseApp;

        $licenseapp->license_key = $request->input('license_key');
        $licenseapp->app_version = $request->input('app_version');
        $licenseapp->domain = $request->input('domain');
        $licenseapp->client = $request->input('client');
        $licenseapp->status = $request->input('status');
        $licenseapp->end_date = $request->input('end_date');
        $licenseapp->created_by = Auth::user()->id;

        $licenseapp->save();

        return redirect()->route('licenseapp.index')->with('success', 'The record was saved!');
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        $licenseapp = LicenseApp::findOrFail($id);

        return view('license::licenseapp.show', compact('licenseapp'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $licenseapp = LicenseApp::findOrFail($id);

        return view('license::licenseapp.edit', compact('licenseapp'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id) 
    {
        $licenseapp = LicenseApp::findOrFail($id);

        $licenseapp->license_key = $request->input('license_key');
        $licenseapp->app_version = $request->input('app_version');
        $licenseapp->domain = $request->input('domain');
        $licenseapp->client = $request->input('client');
        $licenseapp->status = $request->input('status');
        $licenseapp->end_date = $request->input('end_date');
        $licenseapp->created_by = Auth::user()->id;

        $licenseapp->save();

        return redirect()->route('licenseapp.index')->with('success', 'The record was updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id) 
    {
        $licenseapp = LicenseApp::findOrFail($id);

        if (Auth::user()->role_id == '1') {
            $licenseapp->delete();

            return redirect()->route('licenseapp.index')->with('success', __('Deleted Successfully'));

        }else{
        
            return redirect()->back()->with('error', __('Delete record is not allowed if you are not SuperAdmin!'));

        }
    }

    // We check the license compatibility with the Client app
    public function verifyLicense(Request $request)
    {
        \Log::debug('HIT APP LICENSE SERVER');

        $request->validate([
            'license_key' => 'required|string',
            // 'domain' => 'required|string',
        ]);

        // Checking the license on localhost with both sites on the same server will give error (Base table or view not found: 1146 Table 'licenses' doesn't exist) - So, test it on external server
        $licenseKey = $request->input('license_key');
        $clientIP = $request->ip();
        $licenseapp = LicenseApp::where('license_key', $licenseKey)->first();

        if (!$licenseapp) {
            return response()->json([
                'status' => 'Inactive',
                'valid' => false,
                'message' => 'License not found.',
            ], 404);
        }

        // Normalize domains for comparison - maybe the client sends localhost instead http://localhost
        // $licenseDomain = rtrim(strtolower(parse_url($licenseapp->domain, PHP_URL_HOST) ?? $licenseapp->domain), '/');
        // $requestDomain = rtrim(strtolower(parse_url($request->domain, PHP_URL_HOST) ?? $request->domain), '/');
        /*if ($licenseapp->domain !== $request->domain) {
            return response()->json([
                'status' => 'Inactive',
                'valid' => false,
                'message' => 'Domain mismatch.',
            ], 403);
        }*/

        if ($licenseapp->status !== 'Active') {
            \Log::debug('License is inactive.');
            return response()->json([
                'status' => 'Inactive',
                'valid' => false,
                'message' => 'License is inactive.',
            ], 200); // 200 because it’s a valid response with inactive license
        }

        \Log::debug('clientAppIP: ' . $clientIP);
        
        $response = Http::get("http://ip-api.com/json/{$clientIP}");
        if ($response->successful()) {
            $geo = $response->json();

            \Log::debug('IP GEO', [
                'ip' => $clientIP,
                'country' => $geo['country'] ?? null,
                'region' => $geo['regionName'] ?? null,
                'city' => $geo['city'] ?? null,
                'isp' => $geo['isp'] ?? null,
                'org' => $geo['org'] ?? null,
            ]);
        }
        
        \Log::debug('clientAppLicenseKey: ' . $licenseKey);
        \Log::debug('______________________________');

        return response()->json([
            'status' => 'Active',
            'valid' => true,
            'license_key' => $licenseapp->license_key,
            'end_date' => $licenseapp->end_date,
        ]);
    }

    // We check the availability with the Client application version
    public function verifyAppVersion(Request $request)
    {
        \Log::debug('HIT APP Version SERVER');
        $request->validate([
            'app_version' => 'required|string',
            'license_key' => 'required|string',
        ]);

        $clientVersion = $request->input('app_version');
        $clientLicenseKey = $request->input('license_key');

        \Log::debug('clientAppVersion: ' . $clientVersion);
        \Log::debug('clientAppLicenseKey: ' . $clientLicenseKey);

        // Step 1: Verify license
        $licenseapp = LicenseApp::where('license_key', $clientLicenseKey)->first();

        if (!$licenseapp->license_key) {
            \Log::debug('Invalid Client License Key');
            return response()->json([
                'update_available' => false,
                'licensed' => false,
                'message' => 'Invalid license.',
            ]);            
        }

        if ($licenseapp->status != 'Active') {
            \Log::debug('Inactive Client License Key');
            return response()->json([
                'update_available' => false,
                'licensed' => false,
                'message' => 'Inactive license.',
            ]);            
        }

        if (!$licenseapp->app_version) {
            \Log::debug('No App Version Found');
            return response()->json([
                'update_available' => false,
                'licensed' => false,
                'message' => 'No app version.',
            ]);            
        }

        // Step 2: Compare version
        $latestVersion = $licenseapp->app_version;
        $updateAvailable = version_compare($clientVersion, $latestVersion, '<');

        \Log::debug('Client App License: ' . $clientLicenseKey);
        \Log::debug('Client App Update Version: ' . $clientVersion);
        \Log::debug('Client App License on Server: ' . $licenseapp->license_key);
        \Log::debug('Server Latest App Update Version: ' . $latestVersion);
        \Log::debug('Received request data:', $request->all());

        \Log::debug('Incoming app_version request', [
            'license_key' => $clientLicenseKey,
            'client_version' => $clientVersion,
            'license_found' => $licenseapp !== null,
            'license_status' => $licenseapp?->status,
        ]);
        \Log::debug('______________________________');

        return response()->json([
            'licensed' => true,
            'client_version' => $clientVersion,
            'latest_version' => $latestVersion,
            'update_available' => $updateAvailable,
        ]);
    }

    public function allowDownloadFile(Request $request, $app, $file)
    {
        $licenseKey = $request->header('X-License-Key');

        if (!$licenseKey) {
            abort(403, 'License key missing.');
        }

        $licenseapp = LicenseApp::where('license_key', $licenseKey)->first();

        if (!$licenseapp || $licenseapp->status !== 'Active') {
            abort(403, 'License not valid.');
        }

        $remoteUrl = "https://allinsidemarket.eu/Releases_Updates_Apps_DO_NOT_TOUCH/releases/$app/$file";

        $remoteResponse = Http::timeout(30)->get($remoteUrl);

        if (!$remoteResponse->successful()) {
            abort(404, 'File not found.');
        }

        return response()->streamDownload(function () use ($remoteResponse) {
            echo $remoteResponse->body();
        }, $file, [
            'Content-Type' => 'application/zip',
        ]);
    }

    public function copyLicense($id)
    {
        // Find the license
        $licenseapp = LicenseApp::findOrFail($id);

        // Create a duplicate
        $maxid = LicenseApp::orderBy('id', 'desc')->max('id');
        $licensekey = $licenseapp->license_key . '_copied' . $maxid;
        $domain = $licenseapp->domain . '_copied' . $maxid;
        $client = $licenseapp->client . '_copied' . $maxid;
        $created_by = auth()->id();
        $updated_by = auth()->id();

        LicenseApp::create([
            'license_key' => $licensekey,
            'app_version' => $licenseapp->app_version,
            'domain' => $domain,
            'client' => $client,            
            'status' => $licenseapp->status,
            'end_date' => $licenseapp->end_date,          
            'created_by' => $created_by,
            'updated_by' => $updated_by,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('licenseapp.index')->with('success', __('Record Copied!'));
    }
}
