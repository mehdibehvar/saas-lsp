<?php

use App\Core\Bank\Http\Controllers\API\V3\Client\BankAccountController;
use App\Core\Bank\Http\Controllers\API\V3\Client\BankController;
use Illuminate\Support\Facades\Route;

Route::prefix('bank-account')->name('bank-account.')->group(function () {
    Route::get('/', [BankAccountController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [BankAccountController::class, 'show'])->name('show');
    Route::patch('/{id}', [BankAccountController::class, 'signal'])->name('signal')->middleware('auth:api');
});
Route::prefix('bank')->name('bank.')->group(function () {
    Route::get('/', [BankController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [BankController::class, 'show'])->name('show');
    Route::patch('/{id}', [BankController::class, 'signal'])->name('signal')->middleware('auth:api');
});