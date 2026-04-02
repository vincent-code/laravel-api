<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\ProductController;
use App\Http\Controllers\Api\V1\OrderController;

Route::get('/products', [ProductController::class, 'index']);

Route::prefix('orders')->group(function () {
    Route::get('/', [OrderController::class, 'index']);
    Route::get('/{id}', [OrderController::class, 'show']);
    Route::post('/', [OrderController::class, 'store'])->middleware('throttle:orders');
    Route::patch('/{id}/status', [OrderController::class, 'updateStatus']);
});
