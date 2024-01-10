<?php

use App\Core\Location\Http\Controllers\CityController;
use Illuminate\Support\Facades\Route;
use App\Core\Location\Http\Controllers\AddressController;

Route::prefix('core/address')->name('core.location.address.')->group(function () {
    Route::get('list', [AddressController::class, 'list'])->name('list');
    Route::post('save', [AddressController::class, 'save'])->name('save');
    Route::post('{term}/delete', [AddressController::class, 'delete'])->name('delete');
});

Route::prefix('core/city')->name('core.location.city.')->group(function () {
    Route::get('/get-for-select', [CityController::class, 'getForSelect'])
        ->name('getForSelect');
});
