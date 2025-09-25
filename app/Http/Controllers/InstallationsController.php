<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;

class InstallationsController extends Controller
{
    protected string $lockFilePath;

    public function __construct()
    {
        //$this->lockFilePath = base_path('install/installed.lock');
        $this->lockFilePath = storage_path('installed.lock');
        $this->middleware('install.lock')->except('welcome', 'alreadyInstalled', 'step1', 'saveStep1');
    }

    public function alreadyInstalled()
    {
        return view('install.already');
    }

    public function welcome()
    {
        if (File::exists($this->lockFilePath)) {
            // return redirect()->route('install.already');
            return redirect('/home');
        }

        return view('install.welcome');
    }

    public function step(Request $request)
    {
        // Redirect if app is installed and step is not 3
        if (File::exists($this->lockFilePath) && session('step') !== '3') {
            return redirect('/');
        }

        // Set to step 1 only if step is not set already
        if (!$request->session()->has('step')) {
            session()->put('step', '1');
        }

        $step = session('step'); // get whatever step is current (1, 2, 3...)

        // Automatically forget 'step' after rendering step 3 once
        if ($step === '3') {
            session()->forget('step');
        }

        //dd($step);

        return view('install.step', compact('step'));
    }

    public function step1()
    {
        session()->put('step', '1');
        return redirect('/install');
    }

    public function saveStep1(Request $request)
    {
        $request->validate([
            'db_connection' => 'required',
            'db_host' => 'required',
            'db_port' => 'required',
            'db_database' => 'required',
            'db_username' => 'required',
            'db_password' => 'nullable',
        ]);

        // Update the .env file
        $envPath = base_path('.env');
        $envContent = File::get($envPath);

        $envContent = preg_replace('/DB_CONNECTION=.*/', 'DB_CONNECTION=' . $request->db_connection, $envContent);
        $envContent = preg_replace('/DB_HOST=.*/', 'DB_HOST=' . $request->db_host, $envContent);
        $envContent = preg_replace('/DB_PORT=.*/', 'DB_PORT=' . $request->db_port, $envContent);
        $envContent = preg_replace('/DB_DATABASE=.*/', 'DB_DATABASE=' . $request->db_database, $envContent);
        $envContent = preg_replace('/DB_USERNAME=.*/', 'DB_USERNAME=' . $request->db_username, $envContent);
        $envContent = preg_replace('/DB_PASSWORD=.*/', 'DB_PASSWORD=' . $request->db_password, $envContent);

        File::put($envPath, $envContent);

        // Also update runtime config immediately
        config([
            'database.connections.mysql.connection' => $request->db_connection,
            'database.connections.mysql.host' => $request->db_host,
            'database.connections.mysql.port' => $request->db_port,
            'database.connections.mysql.database' => $request->db_database,
            'database.connections.mysql.username' => $request->db_username,
            'database.connections.mysql.password' => $request->db_password,
        ]);

        try {
            \DB::purge('mysql');
            \DB::reconnect('mysql');
            \DB::connection('mysql')->getPdo();

            session()->put('step', '2');
            return redirect()->route('install.step');
        } catch (\Exception $e) {
            session()->put('step', '1');
            return back()->withErrors(['db' => 'Database connection failed: ' . $e->getMessage()]);
        }
    }

    public function step2()
    {
        session()->put('step', '2');
        return redirect()->route('install.step');
    }

    public function step3()
    {
        session()->put('step', '3');
        return redirect()->route('install.step');
    }

    public function runMigration()
    {
        if (session('step') !== '2') {
            return redirect()->route('install.step1')
                ->with('error', 'Please complete Step 1 before running migrations.');
        }

        try {
            \DB::connection()->getPdo();

            Artisan::call('migrate', ['--force' => true]);

            File::put($this->lockFilePath, 'installed');

            // ✅ Move to step 3 only after success
            session()->put('step', '3');

            return redirect()->route('install.step3');
        } catch (\Exception $e) {
            // ❌ Keep them on step 2
            session()->put('step', '2');
            return back()->with('error', 'Migration failed: ' . $e->getMessage());
        }
    }

}
