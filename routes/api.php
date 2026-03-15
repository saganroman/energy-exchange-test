<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CompanyController;

// api.version just for demonstration
Route::middleware(['api.version'])->group(function () {
    Route::post('/company', [CompanyController::class, 'store'])->middleware('json.only');
    Route::get('/company/{edrpou}/versions', [CompanyController::class, 'versions']);
});
