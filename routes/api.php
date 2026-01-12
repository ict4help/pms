<?php

use Illuminate\Support\Facades\Route;
use Modules\License\Http\Controllers\LicenseAppController;
use Modules\License\Http\Controllers\LicenseModuleController;

// Check App license & version
Route::post('/verify-license', [LicenseAppController::class, 'verifyLicense']);
Route::post('/verify-appversion', [LicenseAppController::class, 'verifyAppVersion']);

// Check Module license & version
Route::post('/verify-licensemodule', [LicenseModuleController::class, 'verifyLicenseModule']);
Route::post('/verify-modversion', [LicenseModuleController::class, 'verifyModulesVersion']);