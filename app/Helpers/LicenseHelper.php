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

        $licenseServerPath = rtrim($licenseServerPath, '/'); // Avoid SLASH after path
        $apiUrl = $licenseServerPath . '/api/verify-license';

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
            $response = Http::post($apiUrl, [
                'license_key' => $licenseKey,
                // domain could be added later if needed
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