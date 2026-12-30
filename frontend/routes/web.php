<?php
use App\Http\Controllers\{AuthController, ProductController, SaleController};
use App\Http\Middleware\CekToken;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/products');
Route::get('/login', [AuthController::class, 'form']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware(CekToken::class)->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::resource('products', ProductController::class)->only('index','store','update','destroy');
    Route::get('/sales', [SaleController::class, 'create']);
    Route::post('/sales', [SaleController::class, 'store']);
    Route::get('/reports', [SaleController::class, 'report']);
    Route::get('/reports/{id}', [SaleController::class, 'detail']);
});