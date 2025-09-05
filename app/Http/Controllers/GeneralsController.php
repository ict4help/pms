<?php

namespace App\Http\Controllers;

//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Artisan;
use App\Helpers\AppVersionHelper;
use App\Helpers\LicenseHelper;
use ZipArchive;
use App\Models\General;
use App\Models\Timezone;
use App\Models\User;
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
        $general = General::findOrFail($id);
        // $token = getGeneralGeneral('cron_secret_key', 'default_token_here');
        $token = General::first()->cron_secret_key;
        $command = "* * * * * wget -q -O- \"http://localhost/pms/localhost/run-cron?token={$token}\"";

        $users = User::orderBy('id', 'asc')->get();

        $timezones = Timezone::all();
        $appversion = General::value('appversion');

        $updateLogFile = storage_path('logs/update.log');        

        if (!file_exists($updateLogFile)) {
            $updatelogs = ['N/A'];
        } else {
            // Read last 100 lines for performance
            $updatelogs = array_reverse(array_filter(array_slice(file($updateLogFile), -100)));
        }

        $logFile = storage_path('logs/laravel.log');
        $linesToShow = 100; // number of last lines to display

        if (!File::exists($logFile)) {
            $logs = 'No logs found.';
        } else {
            // Read all lines
            $lines = file($logFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

            if (empty($lines)) {
                $logs = 'No logs found.';
            } else {
                // Get the last $linesToShow lines
                $lastLines = array_slice($lines, -$linesToShow);

                // Reverse so latest lines are at the top
                $lastLines = array_reverse($lastLines);

                $logs = implode("\n", $lastLines);
            }
        }

        return view('general.edit', compact('general', 'command', 'timezones', 'updatelogs', 'logs', 'appversion'));
    }

    /**
     * Update the specified resource in storage.
     */
    /*public function update(Request $request, string $id)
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
    }*/

    public function update(Request $request, General $general)
    {
        //
        $data = $request::only(['appname', 'license', 'cron_secret_key', 'cron_job_status', 'imgheight', 'imgwidth', 'showregpage', 'sitepath', 'showdoc', 'showdescr', 'googleanalytic', 'googleanalyticstatus', 'menustylesheetshowstatus', 'timezone', 'licenseapp', 'licenseserverpath', 'appversion', 'updated_by' => Auth::user()->id, ]);

        foreach ($data as $key => $value) {
            if ($general->$key != $value) {
                $general->$key = $value;
            }
        }

        $general->save();

        return redirect()->back()->with('success', 'The record was updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function showCronCommand()
    {
        // $token = getGeneralGeneral('cron_secret_key', 'default_token_here');
        $token = General::first()->cron_secret_key;
        $command = "* * * * * wget -q -O- \"http://localhost/pms/localhost/run-cron?token={$token}\"";

        return view('general.edit', compact('command'));
    }

    public function licenseCheck()
    {
        $result = LicenseHelper::checkLicense();

        $today = \Carbon\Carbon::today();
        $endDate = isset($result['end_date']) ? \Carbon\Carbon::parse($result['end_date']) : null;

        if ($endDate) {
            $isExpired = $endDate->lt($today); // expired if endDate is before today
            $diffInDays = $today->diffInDays($endDate);
            $isExpiringSoon = !$isExpired && $endDate->gt($today) && $diffInDays <= 7;
        } else {
            // Handle missing end_date case here
            $isExpired = false;
            $isExpiringSoon = false;
        }

        /*if (!$result['valid']) {
            return response()->json([
                'status' => 'invalid',
                'message' => __('❌ License is <strong>Invalid</strong>', [
                    'status' => $result['status'] ?? 'Unknown',
                    'message' => $result['message'] ?? 'License is not valid or expired.'
                ]),
            ], 403);
        }*/

        /*if (!$result['valid']) {
            return response()->json([
                'status' => 'Inactive',
                'message' => __('✅ License is <strong>Inactive</strong>', [
                    'status' => $result['status'] ?? 'Unknown',
                    // 'message' => $result['message'] ?? 'License is not valid or expired.'
                    'message' => $result['message'] ?? __('❌ License is <strong>Invalid</strong>'),
                    'expired' => null,
                    'expiring_soon' => null,
                ]),
            ], 200);
        }*/

        if (!$result['valid']) {
            \Log::debug('License is Invalid');
            
            return response()->json([
                'status' => 'Inactive',
                'message' => __('❌ License is <strong>Invalid</strong>', [
                    'status' => $result['status'] ?? 'Unknown',
                    // 'message' => $result['message'] ?? 'License is not valid or expired.'
                    'message' => $result['message'] ?? __('❌ License is <strong>Invalid</strong>'),
                    'expired' => null,
                    'expiring_soon' => null,
                ]),
            ], 404);
        }

        return response()->json([
            'status' => 'Active',
            'license_key' => $result['license_key'] ?? null,
            'message' => __('✅ License is <strong>Active</strong>', ['license' => $result['license_key']]),
            'end_date' => $result['end_date'] ?? null,
            'expired' => $isExpired,
            'expiring_soon' => $isExpiringSoon,
        ]);
    }

    public function importUpdate(Request $request)
    {
        $license = LicenseHelper::checkLicense();
        if (!$license['valid']) {
            return back()->withErrors(['license' => '❌ License is not valid or inactive.']);
        }

        Request::validate([
            'update_file' => 'required|file|mimes:zip|max:51200',
        ]);

        $zipFile = Request::file('update_file');
        $zipPath = storage_path('app/updates/update.zip');
        $extractPath = storage_path('app/updates/temp');
        $backupPath = storage_path('app/updates/backup_' . date('Ymd_His') . '.zip');

        try {
            $currentVersion = AppVersionHelper::getAppVersion();

            // Move uploaded zip to the storage path
            // $zipFile->move(storage_path('app/updates'), 'update.zip');
            $zipFile->move(dirname($zipPath), basename($zipPath));
            $this->logUpdate("Update ZIP created $zipFile");

            // BACKUP existing files that will be overwritten
            $this->backupApp($backupPath, $zipPath);
            $this->logUpdate("Backup created at $backupPath");

            $zip = new ZipArchive;
            if ($zip->open($zipPath) === TRUE) {

                // Read version from version.txt
                $versionInZip = $zip->getFromName('version.txt');
                if (!$versionInZip) {
                    throw new \Exception('version.txt missing from update package.');
                }
                $versionInZip = trim($versionInZip);

                // Validate version format
                if (!$this->validateVersionFormat($versionInZip)) {
                    throw new \Exception("Invalid version format ($versionInZip). Expected format: x.y.z");
                }

                if (version_compare($versionInZip, $currentVersion, '<=')) {
                    throw new \Exception("Update version ($versionInZip) is not newer than current version ($currentVersion).");
                }

                $zip->extractTo($extractPath);
                $zip->close();
            } else {
                throw new \Exception('Failed to open the update ZIP file.');
            }

            \Illuminate\Support\Facades\File::copyDirectory($extractPath, base_path());

            // Composer dump-autoload
            exec('composer dump-autoload');

            // Cleanup extracted files & update zip
            \Illuminate\Support\Facades\File::deleteDirectory($extractPath);
            \Illuminate\Support\Facades\File::delete($zipPath);

            // Save new version in DB
            $maxId = DB::table('Generals')->max('id');
            DB::table('Generals')->where('id', $maxId)->update(
                ['appversion' => $versionInZip]
            );

            $this->logUpdate("Update to version $versionInZip applied successfully.");

            return back()->with('success', '✅ Update applied successfully.');

        } catch (\Exception $e) {
            $this->logUpdate("Update failed: " . $e->getMessage());

            // Attempt rollback if backup exists
            if (file_exists($backupPath)) {
                try {
                    $this->rollbackApp($backupPath, $currentVersion);
                    $this->logUpdate("Rollback successful after failure.");
                } catch (\Exception $rollbackEx) {
                    $this->logUpdate("Rollback failed: " . $rollbackEx->getMessage());
                    return back()->withErrors([
                        'update_file' => '❌ Update failed AND rollback failed. Manual intervention required.',
                    ]);
                }
            }

            return back()->withErrors(['update_file' => '❌ Update failed: ' . $e->getMessage()]);
        }
    }

    protected function backupApp(string $backupPath, string $updateZipPath)
    {
        $updateZip = new ZipArchive();

        if ($updateZip->open($updateZipPath) !== true) {
            throw new \Exception('Cannot open update ZIP.');
        }

        // Step 1: Collect all file paths from the update ZIP
        $filesToBackup = [];
        for ($i = 0; $i < $updateZip->numFiles; $i++) {
            $zipEntry = $updateZip->getNameIndex($i);

            // Skip directories
            if (substr($zipEntry, -1) === '/') continue;

            $filesToBackup[] = $zipEntry;
        }

        $updateZip->close();

        // Step 2: Create backup ZIP
        $zip = new ZipArchive();
        if ($zip->open($backupPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new \Exception('Cannot create backup ZIP.');
        }

        foreach ($filesToBackup as $relativePath) {
            $fullPath = base_path($relativePath);

            if (file_exists($fullPath)) {
                $zip->addFile($fullPath, $relativePath);
            }
        }

        $zip->close();
    }

    protected function rollbackApp(string $backupPath, string $versionToRestore)
    {
        $zip = new ZipArchive();
        if ($zip->open($backupPath) === TRUE) {
            $zip->extractTo(base_path());
            $zip->close();

            // Restore previous version in DB
            $maxId = DB::table('Generals')->max('id');
            DB::table('Generals')->where('id', $maxId)->update(
                ['appversion' => $versionToRestore]
            );

        } else {
            throw new \Exception('Cannot open backup ZIP for rollback.');
        }
    }

    protected function validateVersionFormat(string $version): bool
    {
        return preg_match('/^\d+\.\d+\.\d+$/', $version) === 1;
    }

    protected function logUpdate(string $message)
    {
        $logFile = storage_path('logs/update.log');
        $date = now()->toDateTimeString();
        file_put_contents($logFile, "[$date] $message" . PHP_EOL, FILE_APPEND);
    }

    public function showUpdateLogs()
    {
        $logFile = storage_path('logs/update.log');

        if (!file_exists($logFile)) {
            $logs = ['No update logs found.'];
        } else {
            // Read last 100 lines for performance
            $logs = array_reverse(array_filter(array_slice(file($logFile), -100)));
        }

        return view('general.update-logs', compact('logs'));
    }

    public function runCleanup(Request $request)
    {
        Artisan::call('run:updatecleanup');
        Artisan::call('cache:clear');
        Artisan::call('cache:forget available_locales');
        Artisan::call('config:clear');
        Artisan::call('view:clear');        
        Artisan::call('route:clear');
        shell_exec('composer dump-autoload');
        Artisan::call('optimize:clear');

        return back()->with('success', '✅ Cleanup completed successfully.');
    }

    public function downloadZip()
    {
        $version = \App\Helpers\AppVersionHelper::getRemoteVersion();
        // dd($version);

        if (!$version) {
            abort(500, 'Could not determine remote version.');
        }

        $licenseServerPath = General::orderBy('id', 'desc')->value('licenseserverpath');
        $licenseServerPath = rtrim($licenseServerPath, '/');

        // This should point to the ZIP file, e.g., /updates/update_v1.2.3.zip
        $zipUrl = $licenseServerPath . "/public/releases/serviceauto/update_serviceauto_{$version['latest_version']}.zip";

        try {
            $response = Http::timeout(15)->get($zipUrl);

            if (!$response->successful()) {
                abort(404, 'Update ZIP not found.');
            }

            $filename = "update_serviceauto_{$version['latest_version']}.zip";

            return response($response->body(), 200)
                ->header('Content-Type', 'application/zip')
                ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
        } catch (\Exception $e) {
            abort(404, 'Failed to fetch update file.');
        }
    }
}
