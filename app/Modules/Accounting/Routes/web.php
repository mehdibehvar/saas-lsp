<?php

use App\Modules\Accounting\Entities\AccountingRecord;
use App\Modules\Accounting\Entities\AccountingAccount;
use App\Modules\Accounting\Http\Controllers\AccountingRecordController;
use Illuminate\Support\Facades\Route;
use App\Modules\Accounting\Http\Controllers\AccountController;

Route::prefix('app/accounting/node')
    ->name('accounting.node.')
    ->group(function () {
        Route::get('list', [AccountController::class, 'list'])
            ->can('viewAny', AccountingAccount::class)
            ->name('list');

        Route::post('add', [AccountController::class, 'createOrUpdate'])
            ->can('create', AccountingAccount::class)
            ->name('store');

        Route::post('{accountingAccount}/edit', [AccountController::class, 'createOrUpdate'])
            ->can('update', 'accountingAccount')
            ->name('update');

        Route::post('{accountingAccount}/delete', [AccountController::class, 'delete'])
            ->can('delete', 'accountingAccount')
            ->name('delete');
    });

Route::prefix('app/accounting/record')
    ->name('accounting.record.')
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
