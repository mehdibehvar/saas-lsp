<?php

use App\Modules\Accounting\Entities\AccountingCoding;
use App\Modules\Accounting\Entities\AccountingRecord;
use App\Modules\Accounting\Entities\AccountingCodingNode;
use App\Modules\Accounting\Http\Controllers\AccountingCodingController;
use App\Modules\Accounting\Http\Controllers\AccountingRecordController;
use Illuminate\Support\Facades\Route;
use App\Modules\Accounting\Http\Controllers\AccountingCodingNodeController;

Route::prefix('app/accounting/coding')
    ->name('accounting.coding.')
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

Route::prefix('app/accounting/node')
    ->name('accounting.node.')
    ->group(function () {
        Route::get('list', [AccountingCodingNodeController::class, 'list'])
            ->can('viewAny', AccountingCodingNode::class)
            ->name('list');

        Route::post('add', [AccountingCodingNodeController::class, 'createOrUpdate'])
            ->can('create', AccountingCodingNode::class)
            ->name('store');

        Route::post('{accountingCodingNode}/edit', [AccountingCodingNodeController::class, 'createOrUpdate'])
            ->can('update', 'accountingCodingNode')
            ->name('update');

        Route::post('{accountingCodingNode}/delete', [AccountingCodingNodeController::class, 'delete'])
            ->can('delete', 'accountingCodingNode')
            ->name('delete');
    });
