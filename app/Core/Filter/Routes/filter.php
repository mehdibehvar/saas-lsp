<?php

use App\Core\Location\Http\Controllers\CityController;
use Illuminate\Support\Facades\Route;
use App\Core\Location\Http\Controllers\AddressController;

Route::prefix('core/filter')->name('core.filter.')->group(function () {
    Route::get('list', [AddressController::class, 'list'])->name('list');
    Route::post('save', [AddressController::class, 'save'])->name('save');
    Route::post('{filter}/delete', [AddressController::class, 'delete'])->name('delete');
});
