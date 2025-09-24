<?php

namespace App\Services;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class AnafClient
{
    protected $client;
    protected $testMode;

    public function __construct()
    {
        $this->testMode = (bool) config('efactura.test_mode');

        $this->client = new Client([
            'base_uri' => config('efactura.anaf_base_url'),
            'verify'   => true,
        ]);
    }

    /**
     * Get OAuth2 token (cached until expiry).
     */
    public function getToken()
    {
        return Cache::remember('anaf_access_token', 3500, function () {
            Log::info("Requesting new ANAF access token...");

            $response = $this->client->post(config('efactura.token_url'), [
                'form_params' => [
                    'grant_type'    => 'client_credentials',
                    'client_id'     => config('efactura.client_id'),
                    'client_secret' => config('efactura.client_secret'),
                ],
            ]);

            $data = json_decode($response->getBody()->getContents(), true);

            if (!isset($data['access_token'])) {
                throw new \Exception("Could not fetch ANAF access token");
            }

            return $data['access_token'];
        });
    }

    /**
     * Upload invoice XML to ANAF.
     */
    public function uploadInvoice(string $xmlPath)
    {
        Log::info("Uploading invoice to ANAF", ['xmlPath' => $xmlPath]);

        $token = $this->getToken();

        $response = $this->client->request('POST', 'factura/upload', [
            'headers' => [
                'Authorization' => 'Bearer ' . $token,
            ],
            'multipart' => [
                [
                    'name'     => 'file',
                    'contents' => fopen($xmlPath, 'r'),
                    'filename' => basename($xmlPath),
                ],
            ],
        ]);

        return json_decode($response->getBody()->getContents(), true);
    }

    /**
     * Check invoice status.
     */
    public function checkStatus(string $id)
    {
        $token = $this->getToken();

        $response = $this->client->get("factura/status/{$id}", [
            'headers' => [
                'Authorization' => 'Bearer ' . $token,
            ],
        ]);

        return json_decode($response->getBody()->getContents(), true);
    }

    /**
     * Download invoice result (ZIP).
     */
    public function downloadResult(string $id)
    {
        $token = $this->getToken();

        $response = $this->client->get("factura/download/{$id}", [
            'headers' => [
                'Authorization' => 'Bearer ' . $token,
            ],
        ]);

        return $response->getBody()->getContents(); // binary zip
    }
}
