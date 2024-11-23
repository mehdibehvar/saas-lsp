<?php

use App\Core\Bank\Http\Controllers\API\V3\Admin\BankAccountController;
use App\Core\Bank\Http\Controllers\API\V3\Admin\BankController;
use Illuminate\Support\Facades\Route;

Route::prefix('bank-account')->name('bank-account.')->middleware('auth:api')->group(function () {
    Route::get('/', [BankAccountController::class, 'index'])->name('index');
    Route::get('/key-val-list/{field}', [BankAccountController::class, 'keyValList'])->name('keyValList');
    Route::get('/{id}/{field?}', [BankAccountController::class, 'show'])->name('show');
    Route::patch('/{id}', [BankAccountController::class, 'signal'])->name('signal');
    Route::post('/', [BankAccountController::class, 'store'])->name('store');
    Route::put('/{id}', [BankAccountController::class, 'update'])->name('update');
    Route::delete('/{id}', [BankAccountController::class, 'delete'])->name('delete');
});
Route::prefix('bank')->name('bank.')->middleware('auth:api')->group(function () {
    Route::get('/', [BankController::class, 'index'])->name('index');
    Route::get('/key-val-list/{field}', [BankController::class, 'keyValList'])->name('keyValList');
    Route::get('/{id}/{field?}', [BankController::class, 'show'])->name('show');
    Route::patch('/{id}', [BankController::class, 'signal'])->name('signal');
    Route::post('/', [BankController::class, 'store'])->name('store');
    Route::put('/{id}', [BankController::class, 'update'])->name('update');
    Route::delete('/{id}', [BankController::class, 'delete'])->name('delete');
});