<?php

use Illuminate\Support\Facades\Route;
use Modules\License\Http\Controllers\LicenseController;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('licenses', LicenseController::class)->names('license');

    Route::post('license_mass_destroy', [LicenseController::class, 'massDestroy'])->name('license.mass_destroy');
    Route::get('/license/{id}/copy', [LicenseController::class, 'copyLicense'])->name('license.copy');
});
