<?php

return [
    'name' => 'EFactura',

     /*
    |--------------------------------------------------------------------------
    | eFactura Module Configuration
    |--------------------------------------------------------------------------
    */

    // ANAF Test Mode
    'test_mode' => env('ANAF_TEST_MODE'),

    // ANAF API base URL (test or production)
    'anaf_base_url' => env('ANAF_BASE_URL', 'https://api.anaf.ro/efactura/'),

    // Certificate and private key (for real API calls)
    'token_url'      => env('ANAF_TOKEN_URL', 'https://api.anaf.ro/oauth/token'),
    'client_id'      => env('ANAF_CLIENT_ID'),
    'client_secret'  => env('ANAF_CLIENT_SECRET'),
    'cert_path' => env('ANAF_CERT_PATH', storage_path('certs/cert.pem')),
    'key_path'  => env('ANAF_KEY_PATH', storage_path('certs/key.pem')),
];
