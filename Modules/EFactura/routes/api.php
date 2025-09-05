<?php

use Illuminate\Support\Facades\Route;
use Modules\EFactura\Http\Controllers\EFacturaController;

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::apiResource('efacturas', EFacturaController::class)->names('efactura');
});
