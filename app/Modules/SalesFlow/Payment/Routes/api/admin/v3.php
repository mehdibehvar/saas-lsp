<?php

use App\Modules\SalesFlow\Payment\Http\Controllers\API\V3\Admin\GatewayController;
use App\Modules\SalesFlow\Payment\Http\Controllers\API\V3\Admin\PaymentController;
use Illuminate\Support\Facades\Route;

Route::prefix('gateway')->name('gateway.')->middleware('auth:api')->group(function () {
    Route::get('/', [GatewayController::class, 'index'])->name('index');
    Route::get('/key-val-list/{field}', [GatewayController::class, 'keyValList'])->name('keyValList');
    Route::get('/{id}/{field?}', [GatewayController::class, 'show'])->name('show');
    Route::patch('/{id}', [GatewayController::class, 'signal'])->name('signal');
    Route::post('/', [GatewayController::class, 'store'])->name('store');
    Route::put('/{id}', [GatewayController::class, 'update'])->name('update');
    Route::delete('/{id}', [GatewayController::class, 'delete'])->name('delete');
});
Route::prefix('payment')->name('payment.')->middleware('auth:api')->group(function () {
    Route::get('/', [PaymentController::class, 'index'])->name('index');
    Route::get('/key-val-list/{field}', [PaymentController::class, 'keyValList'])->name('keyValList');
    Route::post('{id}/add-comment', [PaymentController::class, 'addComment'])->name('add-comment');
    Route::get('/{id}/{field?}', [PaymentController::class, 'show'])->name('show');
    Route::patch('/{id}', [PaymentController::class, 'signal'])->name('signal');
    Route::post('/', [PaymentController::class, 'store'])->name('store');
    Route::put('/{id}', [PaymentController::class, 'update'])->name('update');
    Route::delete('/{id}', [PaymentController::class, 'delete'])->name('delete');
});