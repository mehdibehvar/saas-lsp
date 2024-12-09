<?php
/**
 * TODO: این روت‌ها تا زمانی که کلاینت ما بازنویسی نشوند
 * برای اینکه جلوی ایجاد روت‌های قدیمی یا اضافه گرفته شوند نوشته شده است.
 * هر زمانی که کلاینت یک فریمورک برای رندر کردن درست jsonها داشته باشد
 * این روت‌ها حذف و مستقیما از روت‌های ورژن۳ استفاده خواهد شد
 */

use App\Modules\SalesFlow\Receivable\Http\Controllers\ProformaFormController;
use Illuminate\Support\Facades\Route;

Route::prefix('mg/proforma')
    ->middleware(['auth'])
    ->name('mg.proforma.')
    ->group(function () {

        Route::get('form/{mobile}', [ProformaFormController::class, 'form'])
            ->name('form')
        ;

    });
