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

use App\Core\Location\Http\Controllers\API\V3\Client\CityController;
use Illuminate\Support\Facades\Route;

// Route::prefix('address')->name('address.')->group(function () {
//    Route::get('/', [AddressController::class, 'index'])->name('index');
//    Route::get('/{id}', [AddressController::class, 'show'])->name('show');
// });
Route::prefix('city')->name('city.')->group(static function (): void {
    Route::get('/', [CityController::class, 'index'])->name('index');
    //    Route::get('/{id}', [CityController::class, 'show'])->name('show');
});
// Route::prefix('province')->name('province.')->group(function () {
//    Route::get('/', [ProvinceController::class, 'index'])->name('index');
//    Route::get('/{id}', [ProvinceController::class, 'show'])->name('show');
// });
// Route::prefix('country')->name('country.')->group(function () {
//    Route::get('/', [CountryController::class, 'index'])->name('index');
//    Route::get('/{id}', [CountryController::class, 'show'])->name('show');
// });
