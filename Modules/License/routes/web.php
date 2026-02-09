<?php

use Illuminate\Support\Facades\Route;
use Modules\License\Http\Controllers\LicenseController;
use Modules\License\Http\Controllers\LicenseAppController;
use Modules\License\Http\Controllers\LicenseModuleController;

Route::get('/download/{app}/{file}', [LicenseAppController::class, 'allowDownloadFile']);

Route::middleware(['auth', 'verified'])->group(function () {
    //License
    Route::resource('license', 'Modules\License\Http\Controllers\LicenseController');
    // Route::resource('license', LicenseController::class)->names('license');
    Route::post('license_mass_destroy', [LicenseController::class, 'massDestroy'])->name('license.mass_destroy');
    
    //LicenseApp
    Route::resource('licenseapp', 'Modules\License\Http\Controllers\LicenseAppController');
    // Route::resource('licenseapp', LicenseAppController::class)->names('licenseapp');
    Route::post('licenseapp_mass_destroy', [LicenseAppController::class, 'massDestroy'])->name('licenseapp.mass_destroy');
    Route::get('/licenseapp/{id}/copy', [LicenseAppController::class, 'copyLicense'])->name('licenseapp.copy');

    //LicenseModule
    Route::resource('licensemodule', 'Modules\License\Http\Controllers\LicenseModuleController');
    // Route::resource('licensemodule', LicenseModuleController::class)->names('licensemodule');    
    Route::post('licensemodule_mass_destroy', [LicenseModuleController::class, 'massDestroy'])->name('licensemodule.mass_destroy');
    Route::get('/licensemodule/{id}/copy', [LicenseModuleController::class, 'copyLicenseModule'])->name('licensemodule.copy');
    
});
