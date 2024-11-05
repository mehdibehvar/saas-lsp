<?php

use App\Modules\Accounting\Http\Controllers\API\V3\Admin\AccountingRecordController;
use App\Modules\Accounting\Http\Controllers\API\V3\Admin\AccountingDocumentController;
use App\Modules\Accounting\Http\Controllers\API\V3\Admin\AccountingAccountController;
use Illuminate\Support\Facades\Route;

Route::prefix('accounting-record')->name('accounting-record.')->middleware('auth:api')->group(function () {
    Route::get('/', [AccountingRecordController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [AccountingRecordController::class, 'show'])->name('show');
    Route::get('/key-val-list/{field}', [AccountingRecordController::class, 'keyValList'])->name('keyValList');
    Route::patch('/{id}', [AccountingRecordController::class, 'signal'])->name('signal');
    Route::post('/', [AccountingRecordController::class, 'store'])->name('store');
    Route::put('/{id}', [AccountingRecordController::class, 'update'])->name('update');
    Route::delete('/{id}', [AccountingRecordController::class, 'delete'])->name('delete');
});
Route::prefix('accounting-document')->name('accounting-document.')->middleware('auth:api')->group(function () {
    Route::get('/', [AccountingDocumentController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [AccountingDocumentController::class, 'show'])->name('show');
    Route::get('/key-val-list/{field}', [AccountingDocumentController::class, 'keyValList'])->name('keyValList');
    Route::patch('/{id}', [AccountingDocumentController::class, 'signal'])->name('signal');
    Route::post('/', [AccountingDocumentController::class, 'store'])->name('store');
    Route::put('/{id}', [AccountingDocumentController::class, 'update'])->name('update');
    Route::delete('/{id}', [AccountingDocumentController::class, 'delete'])->name('delete');
});
Route::prefix('accounting-account')->name('accounting-account.')->middleware('auth:api')->group(function () {
    Route::get('/', [AccountingAccountController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [AccountingAccountController::class, 'show'])->name('show');
    Route::get('/key-val-list/{field}', [AccountingAccountController::class, 'keyValList'])->name('keyValList');
    Route::patch('/{id}', [AccountingAccountController::class, 'signal'])->name('signal');
    Route::post('/', [AccountingAccountController::class, 'store'])->name('store');
    Route::put('/{id}', [AccountingAccountController::class, 'update'])->name('update');
    Route::delete('/{id}', [AccountingAccountController::class, 'delete'])->name('delete');
});