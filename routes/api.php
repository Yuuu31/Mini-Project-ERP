<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware(['auth:sanctum', 'active'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    Route::get('/transactions', [TransactionController::class, 'index']);
    Route::get('/transactions/{id}', [TransactionController::class, 'show'])->whereNumber('id');

    Route::middleware('can:owner')->group(function () {
        Route::post('/transactions/sell', [TransactionController::class, 'sell']);
        Route::post('/transactions/buy', [TransactionController::class, 'buy']);
        Route::post('/transactions/{id}/batal', [TransactionController::class, 'batal'])->whereNumber('id');
        Route::post('/transactions/{id}/retur', [TransactionController::class, 'retur'])->whereNumber('id');
    });
});
