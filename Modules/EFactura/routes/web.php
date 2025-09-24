<?php

use Illuminate\Support\Facades\Route;
use Modules\EFactura\Http\Controllers\EFacturaController;

Route::middleware(['auth', 'verified'])->group(function () {
    // resourceful routes: index, create, store, show, edit, update, destroy
    Route::resource('efactura', EFacturaController::class)->names('efactura');

    // Generate UBL XML from invoice
    Route::post('/efactura/generateUBL', [EFacturaController::class, 'generateUBL'])->name('efactura.generateUBL');

    // Send XML to ANAF
    Route::post('/efactura/send', [EFacturaController::class, 'send'])->name('efactura.send');
    Route::post('/efactura/resend/{id}', [EFacturaController::class, 'resend'])->name('efactura.resend');

    // Check status by ANAF ID
    Route::get('/efactura/status/{id}', [EFacturaController::class, 'status'])->name('efactura.status');

    // Download result ZIP
    Route::get('/efactura/download/{id}', [EFacturaController::class, 'download'])->name('efactura.download');
});

