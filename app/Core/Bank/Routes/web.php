<?php

use Illuminate\Support\Facades\Route;
use App\Core\Bank\Http\Controllers\BankAccountController;
use App\Core\Bank\Http\Controllers\BankController;

Route::prefix('core/bank-account')->name('core.bank.account.')->group(function () {
    Route::get('list', [BankAccountController::class, 'list'])->name('list');
    Route::post('save', [BankAccountController::class, 'save'])->name('save');
    Route::post('{id}/delete', [BankAccountController::class, 'delete'])->name('delete');
});

Route::prefix('core/bank')->name('core.bank.')->group(function () {
    Route::get('/get-for-select', [BankController::class, 'getForSelect'])
        ->name('getForSelect');
});
