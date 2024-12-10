<?php

use App\Modules\SalesFlow\Receivable\Http\Controllers\API\V3\Admin\ProformaController;
use Illuminate\Support\Facades\Route;

Route::prefix('proforma')
    ->name('proforma.')
    ->middleware('auth:api')
    ->group(function () {

        Route::get('index', [ProformaController::class, 'index'])
            ->name('index')
        ;

        Route::get('form-data/{mobile}', [ProformaController::class, 'formData'])
            ->name('formData')
        ;

});
