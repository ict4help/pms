<?php

use Illuminate\Support\Facades\Route;
use Modules\License\Http\Controllers\LicenseController;

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::apiResource('licenses', LicenseController::class)->names('license');

    Route::post('/verify-license', [LicenseController::class, 'verifyLicense']);
    Route::post('/verify-appversion', [LicenseController::class, 'verifyAppVersion']);
});
