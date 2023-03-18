<?php

use App\Modules\Accounting\Entities\AccountingCoding;
use App\Modules\Accounting\Entities\AccountingRecord;
use App\Modules\Accounting\Http\Controllers\AccountingCodingController;
use App\Modules\Accounting\Http\Controllers\AccountingRecordController;
use Illuminate\Support\Facades\Route;

Route::prefix('app/accounting/accountingCoding')
    ->middleware('auth')
    ->name('accounting.accountingCoding.')
    ->group(function () {
        Route::get('list', [AccountingCodingController::class, 'list'])
            ->can('viewAny', AccountingCoding::class)
            ->name('list');

        Route::post('add', [AccountingCodingController::class, 'createOrUpdate'])
            ->can('create', AccountingCoding::class)
            ->name('store');

        Route::post('{accountingCoding}/edit', [AccountingCodingController::class, 'createOrUpdate'])
            ->can('update', 'accountingCoding')
            ->name('update');

        Route::post('{accountingCoding}/delete', [AccountingCodingController::class, 'delete'])
            ->can('delete', 'accountingCoding')
            ->name('delete');
    });

Route::prefix('app/accounting/accountingRecord')
    ->middleware('auth')
    ->name('accounting.accountingRecord.')
    ->group(function () {
        Route::get('list', [AccountingRecordController::class, 'list'])
            ->can('viewAny', AccountingRecord::class)
            ->name('list');

        Route::post('add', [AccountingRecordController::class, 'createOrUpdate'])
            ->can('create', AccountingRecord::class)
            ->name('store');

        Route::post('{accountingRecord}/edit', [AccountingRecordController::class, 'createOrUpdate'])
            ->can('update', 'accountingRecord')
            ->name('update');

        Route::post('{accountingRecord}/delete', [AccountingRecordController::class, 'delete'])
            ->can('delete', 'accountingRecord')
            ->name('delete');
    });
