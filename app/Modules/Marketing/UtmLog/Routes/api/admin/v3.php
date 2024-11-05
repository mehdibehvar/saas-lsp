<?php

use App\Modules\Marketing\UtmLog\Http\Controllers\API\V3\Admin\UtmLogController;
use Illuminate\Support\Facades\Route;

Route::prefix('utm-log')->name('utm-log.')->middleware('auth:api')->group(function () {
    Route::get('/', [UtmLogController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [UtmLogController::class, 'show'])->name('show');
    Route::get('/key-val-list/{field}', [UtmLogController::class, 'keyValList'])->name('keyValList');
    Route::patch('/{id}', [UtmLogController::class, 'signal'])->name('signal');
    Route::post('/', [UtmLogController::class, 'store'])->name('store');
    Route::put('/{id}', [UtmLogController::class, 'update'])->name('update');
    Route::delete('/{id}', [UtmLogController::class, 'delete'])->name('delete');
});