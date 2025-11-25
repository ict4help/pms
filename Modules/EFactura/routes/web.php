<?php

use Illuminate\Support\Facades\Route;
use Modules\Efactura\Http\Controllers\EfacturaController;

Route::middleware(['auth', 'verified'])->group(function () {
    // resourceful routes: index, create, store, show, edit, update, destroy
    Route::resource('efacturas', EfacturaController::class)->names('efactura');

    // Generate UBL XML from invoice
    Route::post('/efactura/generateUBL', [EfacturaController::class, 'generateUBL'])->name('efactura.generateUBL');

    // Send XML to ANAF
    Route::post('/efactura/send', [EfacturaController::class, 'send'])->name('efactura.send');
    Route::post('/efactura/resend/{id}', [EfacturaController::class, 'resend'])->name('efactura.resend');

    // Check status by ANAF ID
    Route::get('/efactura/status/{id}', [EfacturaController::class, 'status'])->name('efactura.status');

    // Download result ZIP
    Route::get('/efactura/download/{id}', [EfacturaController::class, 'download'])->name('efactura.download');
});

