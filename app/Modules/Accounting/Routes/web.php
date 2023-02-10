<?php

use Illuminate\Support\Facades\Route;

use App\Modules\Accounting\Http\Controllers\AccountingController;

Route::prefix('accounting')->group(function() {
    Route::get('/', [AccountingController::class, 'index']);
});

Route::prefix('accounting/staff-salaries')->group(function () {
    Route::get('list', function () {
        abort(404);
        return app_view('module.accounting.staff-salaries.list');
    })->name('accounting-staff-salaries-list');
});

Route::prefix('accounting/transaction')->group(function () {
    Route::get('list', function () {
        return app_view('module.accounting.transactions.list');
    })->name('accounting-transaction-list');
});

Route::prefix('accounting')->group(function () {
    Route::get('reports', function () {
        return app_view('module.accounting.reports');
    })->name('accounting-reports');
    Route::get('setting', function () {
        return app_view('module.accounting.setting');
    })->name('accounting-setting');
});
