<?php

use Illuminate\Support\Facades\Route;
use Modules\License\Http\Controllers\LicenseController;

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    // Route::apiResource('licenses', LicenseController::class)->names('license');

    // We use the api file under the route folder on the main app, because on the clients app the license check is pointing to api/verify-license and we don't want to change on all client apps 
    // Route::post('/verify-license', [LicenseController::class, 'verifyLicense']);
    // Route::post('/verify-appversion', [LicenseController::class, 'verifyAppVersion']);
});
