<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use App\Models\Setting;

class AppVersionHelper
{

	public static function getAppVersion(): string
    {
        return DB::table('settings')->value('appversion') ?? '1.0.0';
    }

    public static function getRemoteVersion (): array
    {
        $currentVersion = Setting::orderBy('id', 'desc')->value('appversion');
        $licenseKey = Setting::orderBy('id', 'desc')->value('license');
        $licenseServerPath = Setting::orderBy('id', 'desc')->value('licenseserverpath');

        $licenseServerPath = rtrim($licenseServerPath, '/'); // Avoid trailing slash
        $apiUrl = $licenseServerPath . '/api/verify-appversion';

        \Log::debug('______________________');
        \Log::debug('Update Server check URL: ' . $apiUrl);

        if (!$licenseKey) {
            \Log::debug('No license found.');
            return [
                'update_available' => false,
                'licensed' => false,
                'client_version' => null,
                'latest_version' => null,
                'message' => 'No license found.'
            ];
        }

        if (!$licenseServerPath) {
            \Log::debug('License server URL not configured.');
            return [
                'update_available' => false,
                'licensed' => false,
                'client_version' => null,
                'latest_version' => null,
                'message' => 'License server URL not configured.'
            ];
        }

        try {
            // Send POST request with app_version and license_key
            $response = Http::post($apiUrl, [
                'app_version' => $currentVersion,
                'license_key' => $licenseKey,
            ]);

            \Log::debug('currentVersion: ' . $currentVersion);
            \Log::debug('licenseKey: ' . $licenseKey);
            \Log::debug('App version check response status: ' . $response->status());
            // \Log::debug('App version check response body: ' . $response->body());            

            if (!$response->ok()) {
                \Log::debug('License server error.');
                return [
                    'update_available' => false,
                    'licensed' => false,
                    'client_version' => null,
                    'latest_version' => null,
                    'message' => 'License server error.'
                ];
            }

            $data = $response->json();

            return [
                'licensed' => $data['licensed'] ?? false,
                'client_version' => $data['client_version'] ?? $currentVersion,
                'latest_version' => $data['latest_version'] ?? null,
                'update_available' => $data['update_available'] ?? false,
                'message' => $data['message'] ?? '',
            ];
        } catch (\Exception $e) {
            \Log::debug('Connection failed: ' . $e->getMessage());
            return [
                'update_available' => false,
                'licensed' => false,
                'client_version' => null,
                'latest_version' => null,
                'message' => 'Connection failed: ' . $e->getMessage()
            ];
        }
    }

    public static function remoteUpdateFileExists(): bool
    {
        $version = self::getRemoteVersion();
        if (!$version) {
            return false;
        }

        // $url = "https://your-server.com/releases/update_v{$version}.zip";
        $url = "$licenseServerPath . '/public/releases/serviceauto/update_serviceauto_{$version['latest_version']}.zip'";

        try {
            $response = Http::timeout(5)->head($url);
            return $response->successful();
        } catch (\Exception $e) {
            return false;
        }
    }

}