<?php

use Illuminate\Support\Facades\Route;
use Modules\EFactura\Http\Controllers\EFacturaController;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('efactura', EFacturaController::class)->names('efactura');
    Route::post('/efactura/generateUBL', [EFacturaController::class, 'generateUBL'])->name('efactura.generateUBL');
});
