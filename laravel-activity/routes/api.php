<?php

use App\Http\Controllers\Api\V1\ProductController;
use App\Http\Controllers\CategoryController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::get('products/queries', [ProductController::class, 'queries'])
        ->name('products.queries');

    Route::apiResource('products', ProductController::class)
        ->only(['index', 'show']);

    Route::apiResource('categories', CategoryController::class)
        ->only(['index', 'show']);
});
