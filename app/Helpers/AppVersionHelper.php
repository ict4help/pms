<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use App\Models\General;

class AppVersionHelper
{
    public static function getAppVersion(): string
    {
        return General::value('appversion') ?? '1.0.0';
    }

    public static function getRemoteVersion(): array
    {
        $currentVersion = General::orderBy('id', 'desc')->value('appversion');
        $licenseKey = General::orderBy('id', 'desc')->value('license');
        $licenseServerPath = rtrim(General::orderBy('id', 'desc')->value('licenseserverpath'), '/');

        if (!$licenseKey) {
            return [
                'update_available' => false,
                'licensed' => false,
                'client_version' => null,
                'latest_version' => null,
                'message' => 'No license found.'
            ];
        }

        if (!$licenseServerPath) {
            return [
                'update_available' => false,
                'licensed' => false,
                'client_version' => null,
                'latest_version' => null,
                'message' => 'License server URL not configured.'
            ];
        }

        $apiUrl = $licenseServerPath . '/api/verify-appversion';

        try {
            // Send POST request with license key and app version
            $certFile  = storage_path('certs/cert.pem');
            $chainFile = storage_path('certs/chain.pem');
            $fullchain = tempnam(sys_get_temp_dir(), 'ssl_fullchain_');
            file_put_contents($fullchain, file_get_contents($certFile));
            file_put_contents($fullchain, file_get_contents($chainFile), FILE_APPEND);

            $response = Http::withOptions([
                'verify' => $fullchain,
                'timeout' => 5,
            ])->post($apiUrl, [
                'license_key' => $licenseKey,
                'app_version' => $currentVersion,
            ]);

            if (!$response->ok()) {
                return [
                    'update_available' => false,
                    'licensed' => false,
                    'client_version' => $currentVersion,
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
            return [
                'update_available' => false,
                'licensed' => false,
                'client_version' => $currentVersion,
                'latest_version' => null,
                'message' => 'Connection failed: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Returns the proxy URL for downloading the update ZIP
     */
    // public static function getUpdateZipUrl(): ?string
    // {
    //     $version = self::getRemoteVersion();

    //     if (!$version || !$version['latest_version'] || !$version['licensed'] || !$version['update_available']) {
    //         return null;
    //     }

    //     $licenseServerPath = rtrim(General::orderBy('id', 'desc')->value('licenseserverpath'), '/');

    //     // Server-side proxy handles streaming the ZIP file
    //     return $licenseServerPath . "/download/pms/update_pms_{$version['latest_version']}.zip";
    // }

    /**
     * Checks if the update ZIP exists via server-side proxy
     */
    // public static function remoteUpdateFileExists(): bool
    // {
    //     $zipUrl = self::getUpdateZipUrl();
    //     $licenseKey = General::orderBy('id', 'desc')->value('license');

    //     if (!$zipUrl || !$licenseKey) {
    //         return false;
    //     }

    //     try {
    //         $options = ['timeout' => 5];

    //         // SSL for local dev
    //         if (app()->environment('local')) {
    //             $certFile  = storage_path('certs/cert.pem');
    //             $chainFile = storage_path('certs/chain.pem');
    //             $fullchain = tempnam(sys_get_temp_dir(), 'ssl_fullchain_');
    //             file_put_contents($fullchain, file_get_contents($certFile));
    //             file_put_contents($fullchain, file_get_contents($chainFile), FILE_APPEND);
    //             $options['verify'] = $fullchain;
    //         }

    //         $response = Http::withHeaders([
    //             'X-License-Key' => $licenseKey
    //         ])->withOptions($options)->head($zipUrl);

    //         return $response->successful();

    //     } catch (\Exception $e) {
    //         return false;
    //     }
    // }
}
