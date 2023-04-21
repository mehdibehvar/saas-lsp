<?php

use App\Modules\Accounting\Entities\AccountingDocument;
use App\Modules\Accounting\Entities\AccountingAccount;
use App\Modules\Accounting\Http\Controllers\DocumentController;
use Illuminate\Support\Facades\Route;
use App\Modules\Accounting\Http\Controllers\AccountController;

Route::prefix('app/accounting/account')
    ->name('accounting.account.')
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

        Route::post('export', [AccountController::class, 'export'])
            ->can('export', AccountingAccount::class)
            ->name('export');

        Route::post('import', [AccountController::class, 'import'])
            ->can('import', AccountingAccount::class)
            ->name('import');
    });

Route::prefix('app/accounting/document')
    ->name('accounting.document.')
    ->group(function () {
        Route::get('list', [DocumentController::class, 'list'])
            ->can('viewAny', AccountingDocument::class)
            ->name('list');

        Route::get('add', [DocumentController::class, 'add'])
            ->can('create', AccountingDocument::class)
            ->name('add');

        Route::post('add', [DocumentController::class, 'createOrUpdate'])
            ->can('create', AccountingDocument::class)
            ->name('store');

        Route::post('get-related-entities', [DocumentController::class, 'getRelatedEntities'])
            ->can('create', AccountingDocument::class)
            ->name('getRelatedEntities');

        Route::get('{accountingDocument}/edit', [DocumentController::class, 'edit'])
            ->can('update', 'accountingDocument')
            ->name('edit');

        Route::post('{accountingDocument}/edit', [DocumentController::class, 'createOrUpdate'])
            ->can('update', 'accountingDocument')
            ->name('update');

        Route::post('{accountingDocument}/delete', [DocumentController::class, 'delete'])
            ->can('delete', 'accountingDocument')
            ->name('delete');
    });
