<?php

use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\Vendor\ProductController as VendorProductController;
use Illuminate\Support\Facades\Route;

Route::prefix('products')->group(function () {
    Route::get('/', [ProductController::class, 'index']);
});

//Route::middleware('auth:sanctum')->group(function () {
    Route::prefix('vendor')->group(function () {
        Route::apiResource('products', VendorProductController::class);
    });
//});