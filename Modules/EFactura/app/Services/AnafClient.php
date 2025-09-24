<?php

namespace Modules\EFactura\Services;

use GuzzleHttp\Client;

class AnafClient
{
    protected ?Client $client = null; // nullable now
    protected bool $testMode;

    public function __construct()
    {
        // Read configuration from module config (reads env if needed)
        $this->testMode = filter_var(config('efactura.test_mode', true), FILTER_VALIDATE_BOOLEAN);
        $baseUri  = config('efactura.anaf_base_url');
        $certPath = config('efactura.cert_path', storage_path('certs/cert.pem'));
        $keyPath  = config('efactura.key_path', storage_path('certs/key.pem'));

        if (!$this->testMode) {
            // Ensure cert/key files exist in production mode
            if (!file_exists($certPath) || !file_exists($keyPath)) {
                throw new \Exception("ANAF certificate or key not found. Cert: {$certPath}, Key: {$keyPath}");
            }

            $this->client = new Client([
                'base_uri' => $baseUri,
                'cert'     => [$certPath],
                'ssl_key'  => [$keyPath],
                'verify'   => true, // must be true in production
            ]);
        }
    }

    /**
     * Check if ANAF client is in test mode
     *
     * @return bool
     */
    public function isTestMode(): bool
    {
        return $this->testMode;
    }

    /**
     * Upload XML invoice to ANAF
     */
    public function uploadInvoice(string $xmlPath)
    {
        if ($this->testMode) {
            return [
                'id' => uniqid('mock_'),
                'message' => 'Mock upload success',
                'file' => basename($xmlPath),
            ];
        }

        // Only runs in production mode
        if (!$this->client) {
            throw new \Exception('Guzzle client not initialized.');
        }

        $response = $this->client->request('POST', 'factura/upload', [
            'multipart' => [
                [
                    'name' => 'file',
                    'contents' => fopen($xmlPath, 'r'),
                    'filename' => basename($xmlPath),
                ]
            ]
        ]);

        return json_decode($response->getBody(), true);
    }

    /**
     * Check status by ID/token
     */
    public function checkStatus(string $id)
    {
        if ($this->testMode) {
            return [
                'id' => $id,
                'status' => 'processed',
                'message' => 'Mock status: processed successfully',
            ];
        }

        if (!$this->client) {
            throw new \Exception('Guzzle client not initialized.');
        }

        $response = $this->client->get("factura/status/{$id}");
        return json_decode($response->getBody(), true);
    }

    /**
     * Download result ZIP
     */
    public function downloadResult(string $id, string $savePath): string
    {
        if ($this->testMode) {
            $zip = new \ZipArchive();
            if ($zip->open($savePath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) === true) {
                $zip->addFromString("dummy.txt", "This is a dummy file for ID {$id}");
                $zip->close();
            }
            return $savePath;
        }

        if (!$this->client) {
            throw new \Exception('Guzzle client not initialized.');
        }

        $response = $this->client->get("factura/download/{$id}");
        file_put_contents($savePath, (string) $response->getBody());
        return $savePath;
    }
}
