<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TestController;
use App\Http\Controllers\MasterDataController;

Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth.token');

Route::middleware('auth.token')->group(function () {
    Route::get('/ping', [TestController::class, 'ping']);
    Route::get('/master/statuses', [MasterDataController::class, 'statuses']);
    Route::get('/master/provinces', [MasterDataController::class, 'provinces']);
    Route::get('/master/cities', [MasterDataController::class, 'cities']);
    Route::get('/master/districts', [MasterDataController::class, 'districts']);
    Route::get('/master/sub-districts', [MasterDataController::class, 'subDistricts']);
});

