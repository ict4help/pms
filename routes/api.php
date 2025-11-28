<?php

use Illuminate\Support\Facades\Route;
use Modules\License\Http\Controllers\LicenseController;

Route::post('/verify-license', [LicenseController::class, 'verifyLicense']);
Route::post('/verify-appversion', [LicenseController::class, 'verifyAppVersion']);
