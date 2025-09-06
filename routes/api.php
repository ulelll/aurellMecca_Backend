<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\SalesReportController;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('api');

Route::post('/login', [App\Http\Controllers\LoginController::class, 'index'])
    ->name('login');
Route::middleware('auth:api')->group(function () {
    Route::apiResource('users', App\Http\Controllers\UsersController::class);
    Route::apiResource('products', App\Http\Controllers\ProductsController::class);
    Route::apiResource('transactions', App\Http\Controllers\TransactionController::class);
    Route::get('/sales-report', [SalesReportController::class, 'index']);
});

// domain/api/nama
