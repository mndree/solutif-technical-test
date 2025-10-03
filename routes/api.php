<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TestController;
use App\Http\Controllers\MasterDataController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ProductController;

Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth.token');

Route::middleware('auth.token')->group(function () {
    Route::get('/ping', [TestController::class, 'ping']);
    
    // Master Data endpoints
    Route::get('/master/statuses', [MasterDataController::class, 'statuses']);
    Route::get('/master/provinces', [MasterDataController::class, 'provinces']);
    Route::get('/master/cities', [MasterDataController::class, 'cities']);
    Route::get('/master/districts', [MasterDataController::class, 'districts']);
    Route::get('/master/sub-districts', [MasterDataController::class, 'subDistricts']);
    
    // Lead endpoints
    Route::apiResource('leads', LeadController::class);
    Route::patch('/leads/{lead}/status', [LeadController::class, 'updateStatus']);
    Route::get('/leads/statuses/available', [LeadController::class, 'getStatuses']);

    // Customer endpoints
    Route::apiResource('customers', CustomerController::class);
    
    // Product endpoints
    Route::apiResource('products', ProductController::class);
});

