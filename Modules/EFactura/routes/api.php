<?php

use Illuminate\Support\Facades\Route;
use Modules\Efactura\Http\Controllers\EfacturaController;

Route::middleware(['auth', 'verified'])->group(function () {
     Route::apiResource('efacturas', EfacturaController::class)->names('efactura');
});

/*Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {   
});*/
