<?php

use Illuminate\Support\Facades\Route;
use Modules\Efactura\Http\Controllers\EfacturaController;

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::apiResource('efacturas', EfacturaController::class)->names('efactura');
});
