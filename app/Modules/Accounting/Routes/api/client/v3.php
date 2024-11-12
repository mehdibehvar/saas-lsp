<?php

use App\Modules\Accounting\Http\Controllers\API\V3\Client\AccountingRecordController;
use App\Modules\Accounting\Http\Controllers\API\V3\Client\AccountingDocumentController;
use App\Modules\Accounting\Http\Controllers\API\V3\Client\AccountingAccountController;
use Illuminate\Support\Facades\Route;

Route::prefix('accounting-record')->name('accounting-record.')->group(function () {
    Route::get('/', [AccountingRecordController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [AccountingRecordController::class, 'show'])->name('show');
    Route::patch('/{id}', [AccountingRecordController::class, 'signal'])->name('signal')->middleware('auth:api');
});
Route::prefix('accounting-document')->name('accounting-document.')->group(function () {
    Route::get('/', [AccountingDocumentController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [AccountingDocumentController::class, 'show'])->name('show');
    Route::patch('/{id}', [AccountingDocumentController::class, 'signal'])->name('signal')->middleware('auth:api');
});
Route::prefix('accounting-account')->name('accounting-account.')->group(function () {
    Route::get('/', [AccountingAccountController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [AccountingAccountController::class, 'show'])->name('show');
    Route::patch('/{id}', [AccountingAccountController::class, 'signal'])->name('signal')->middleware('auth:api');
});