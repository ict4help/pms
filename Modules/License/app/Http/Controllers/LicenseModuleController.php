<?php

namespace Modules\License\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;
use Modules\License\Models\LicenseModule;
use Modules\License\Models\LicenseApp;
use App\Models\IconIndexPage;
use DB;
use Auth;

class LicenseModuleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $licensemodules = LicenseModule::orderBy('id', 'desc')->get();
        $icons = IconIndexPage::whereIn('iconcode', ['bi bi-binoculars','bi bi-pencil-square','bi bi-trash3-fill',])->pluck('iconcode', 'iconcode');
        $iconview   = $icons['bi bi-binoculars'];
        $iconedit   = $icons['bi bi-pencil-square'];
        $icondelete = $icons['bi bi-trash3-fill'];

        return view('license::licensemodule.index', compact('licensemodules', 'iconview', 'iconedit', 'icondelete'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

        return view('license::licensemodule.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $licensemodule = new LicenseModule;

        $licensemodule->license_key = $request->input('license_key');
        $licensemodule->module_name = $request->input('module_name');
        $licensemodule->module_version = $request->input('module_version');
        $licensemodule->domain = $request->input('domain');
        $licensemodule->client = $request->input('client');
        $licensemodule->status = $request->input('status');
        $licensemodule->end_date = $request->input('end_date');
        $licensemodule->created_by = Auth::user()->id;

        $licensemodule->save();

        return redirect()->route('licensemodule.index')->with('success', 'The record was saved!');
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        $licensemodule = LicenseModule::findOrFail($id);

        return view('license::licensemodule.show', compact('licensemodule'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $licensemodule = LicenseModule::findOrFail($id);

        return view('license::licensemodule.edit', compact('licensemodule'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $licensemodule = LicenseModule::findOrFail($id);

        $licensemodule->license_key = $request->input('license_key');
        $licensemodule->module_name = $request->input('module_name');
        $licensemodule->module_version = $request->input('module_version');
        $licensemodule->domain = $request->input('domain');
        $licensemodule->client = $request->input('client');
        $licensemodule->status = $request->input('status');
        $licensemodule->end_date = $request->input('end_date');
        $licensemodule->updated_by = Auth::user()->id;

        $licensemodule->save();

        return redirect()->route('licensemodule.index')->with('success', 'The record was updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $licensemodule = LicenseModule::findOrFail($id);

        if (Auth::user()->role_id == '1') {
            $licensemodule->delete();

            return redirect()->route('licensemodule.index')->with('success', __('Deleted Successfully'));

        }else{
        
            return redirect()->back()->with('error', __('Delete record is not allowed if you are not SuperAdmin!'));

        }
    }

    // We check the license module compatibility with the Client app
    public function verifyLicenseModule(Request $request)
    {
        \Log::debug('HIT MODULE LICENSE SERVER');

        $request->validate([
            'license_key' => 'required|string',
            // 'domain' => 'required|string',
        ]);

        // Checking the license on localhost with both sites on the same server will give error (Base table or view not found: 1146 Table 'licenses' doesn't exist) - So, test it on external server
        $licenseKey = $request->input('license_key');
        $clientIP = $request->ip();
        $licensemodule = LicenseModule::where('license_key', $licenseKey)->first();

        if (!$licensemodule) {
            return response()->json([
                'status' => 'Inactive',
                'valid' => false,
                'message' => 'License not found.',
            ], 404);
        }

        if ($licensemodule->status !== 'Active') {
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
            'license_key' => $licensemodule->license_key,
            'end_date' => $licensemodule->end_date,
        ]);
    }

    // We check the availability with the Client application version
    public function verifyModulesVersion(Request $request)
    {
        \Log::debug('HIT MODULE VERSION SERVER');
        /*$request->validate([
            'module_version' => 'required|string',
            'license_key' => 'required|string',
        ]);*/

        $clientVersion = $request->input('mod_version');
        $clientLicenseKey = $request->input('license_key');

        \Log::debug('clientModuleVersion: ' . $clientVersion);
        \Log::debug('clientModuleLicenseKey: ' . $clientLicenseKey);

        // Step 1: Verify license
        $licenseapp = LicenseModule::where('license_key', $clientLicenseKey)->first();

        if (!$licenseapp->license_key) {
            \Log::debug('Invalid License Key');
            return response()->json([
                'update_available' => false,
                'licensed' => false,
                'message' => 'Invalid license.',
            ]);            
        }

        if ($licenseapp->status != 'Active') {
            \Log::debug('Inactive License Key');
            return response()->json([
                'update_available' => false,
                'licensed' => false,
                'message' => 'Inactive license.',
            ]);            
        }

        if (!$licenseapp->module_version) {
            \Log::debug('No App Version Found');
            return response()->json([
                'update_available' => false,
                'licensed' => false,
                'message' => 'No app version.',
            ]);            
        }

        // Step 2: Compare version
        $latestVersion = $licenseapp->module_version;
        $updateAvailable = version_compare($clientVersion, $latestVersion, '<');

        \Log::debug('Client Module License: ' . $clientLicenseKey);
        \Log::debug('Client Module Update Version: ' . $clientVersion);
        \Log::debug('Client Module License on Server: ' . $licenseapp->license_key);
        \Log::debug('Server Latest Module Update Version: ' . $latestVersion);

        \Log::debug('Incoming module_version request', [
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

    public function copyLicenseModule($id)
    {
        // Find the license
        $licensemodule = LicenseModule::findOrFail($id);

        // Create a duplicate
        $maxid = LicenseModule::orderBy('id', 'desc')->max('id');
        $licensekey = $licensemodule->license_key . '_copied' . $maxid;
        $modulename = $licensemodule->module_name . '_copied' . $maxid;
        $moduleversion = $licensemodule->module_version . '_copied' . $maxid;
        $domain = $licensemodule->domain . '_copied' . $maxid;
        $client = $licensemodule->client . '_copied' . $maxid;
        $created_by = auth()->id();
        $updated_by = auth()->id();

        LicenseModule::create([
            'license_key' => $licensekey,
            'module_name' => $modulename,
            'module_version' => $moduleversion,
            'domain' => $domain,
            'client' => $client,            
            'status' => $licensemodule->status,
            'end_date' => $licensemodule->end_date,          
            'created_by' => $created_by,
            'updated_by' => $updated_by,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('licensemodule.index')->with('success', __('Record Copied!'));
    }
}
