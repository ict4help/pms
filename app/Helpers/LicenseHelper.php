<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use App\Models\General;

class LicenseHelper
{
    /**
     * Check license validity by calling remote license server.
     *
     * @return array{
     *   valid: bool,
     *   status: string,
     *   message?: string,
     *   license_key?: string,
     *   end_date?: string
     * }
     */

    public static function checkLicense(): array
    {
        $licenseKey = General::orderBy('id', 'desc')->value('licenseapp');
        $licenseServerPath = General::orderBy('id', 'desc')->value('licenseserverpath');
        // $licenseServerPath = preg_replace('#^http://#', 'https://', $licenseServerPath1); // Remove https to ignore SSL pe shared hosting
        $apiUrl = rtrim($licenseServerPath, '/') . '/api/verify-license'; // Avoid SLASH after path        

        \Log::debug('______________________');
        \Log::debug('License check URL: ' . $apiUrl);

        if (!$licenseKey) {
            \Log::debug('No license found.');
            return [
                'valid' => false,
                'status' => 'Inactive',
                'message' => 'No license found.'
            ];
        }

        if (!$licenseServerPath) {
            \Log::debug('License server URL not configured.');
            return [
                'valid' => false,
                'status' => 'Inactive',
                'message' => 'License server URL not configured.'
            ];
        }

        try {
            // Send POST request with JSON body
            /*$response = Http::post($apiUrl, [
                'license_key' => $licenseKey,
                // domain could be added later if needed
            ]);*/

            // Temporar ignore SSL pe shared hosting. Aceasta permite testarea API-ului până ce hostingul rezolvă CA bundle
            // License check connection failed: cURL error 60: SSL certificate problem: unable to get local issuer certificate (see https://curl.haxx.se/libcurl/c/libcurl-errors.html) for https://pms.allinsidemarket.eu/api/verify-license
            $certFile  = storage_path('certs/cert.pem');
            $chainFile = storage_path('certs/chain.pem');
            $fullchain = tempnam(sys_get_temp_dir(), 'ssl_fullchain_');
            file_put_contents($fullchain, file_get_contents($certFile));
            file_put_contents($fullchain, file_get_contents($chainFile), FILE_APPEND);
            $response = Http::withOptions([
                'verify' => $fullchain, // dynamic fullchain
                'timeout' => 5,
            ])->post($apiUrl, [
                'license_key' => $licenseKey,
            ]);

            \Log::debug('License check response status: ' . $response->status());
            // \Log::debug('License check response body: ' . $response->body());

            if (!$response->ok()) {
                // \Log::error("License check failed: HTTP " . $response->status() . ' - ' . $response->body());
                \Log::debug('License server error.');
                return [
                    'valid' => false,
                    'status' => 'Inactive',
                    'message' => 'License server error.'
                ];
            }

            $status = $response->json('status'); // expect "Active" or "Inactive"

            return [
                'valid' => $status === 'Active',
                'status' => $status,
                'license_key' => $response->json('license_key') ?? $licenseKey,
                'end_date' => $response->json('end_date') ?? null,
            ];
        } catch (\Exception $e) {
            \Log::error('License check connection failed: ' . $e->getMessage());
            return [
                'valid' => false,
                'status' => 'Inactive',
                'message' => 'Connection failed: ' . $e->getMessage()
            ];
        }
    }
}