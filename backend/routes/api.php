<?php
use App\Http\Controllers\Api\{AuthController, ProductController, SaleController};
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->name('api.')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::apiResource('products', ProductController::class);
    Route::post('/sales', [SaleController::class, 'store']);
    Route::get('/reports/sales', [SaleController::class, 'report']);
    Route::get('/reports/sales/{sale}', [SaleController::class, 'detail']);
});