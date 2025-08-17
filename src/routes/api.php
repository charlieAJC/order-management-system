<?php

use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\OrderExportController;
use App\Http\Controllers\Api\OrderImportController;
use Illuminate\Support\Facades\Route;

Route::get('ping', function () {
    return ['result' => 'pong'];
});

Route::get('/orders/export', [OrderExportController::class, 'export']);
Route::post('/orders/import', [OrderImportController::class, 'import']);
Route::apiResource('orders', OrderController::class);
