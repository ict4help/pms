<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LicensesController;

Route::post('/verify-license', [LicensesController::class, 'verifyLicense']);