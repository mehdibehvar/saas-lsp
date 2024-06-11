<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

use App\Core\Location\Http\Controllers\AddressController;
use App\Core\Location\Http\Controllers\CityController;
use App\Core\Location\Http\Controllers\CountryController;
use App\Core\Location\Http\Controllers\ProvinceController;
use Illuminate\Support\Facades\Route;

Route::prefix('core/address')->name('core.location.address.')->group(static function (): void {
    Route::get('list', [AddressController::class, 'list'])->name('list');
    Route::post('save', [AddressController::class, 'save'])->name('save');
    Route::post('{term}/delete', [AddressController::class, 'delete'])->name('delete');
});

Route::prefix('core/city')->name('core.location.city.')->group(static function (): void {
    Route::get('/get-for-select', [CityController::class, 'getForSelect'])
        ->name('getForSelect')
    ;
});

Route::prefix('core/country')->name('core.location.country.')->group(static function (): void {
    Route::get('/get-for-select', [CountryController::class, 'getForSelect'])
        ->name('getForSelect')
    ;
});

Route::prefix('core/province')->name('core.location.province.')->group(static function (): void {
    Route::get('/get-for-select', [ProvinceController::class, 'getForSelect'])
        ->name('getForSelect')
    ;
});
