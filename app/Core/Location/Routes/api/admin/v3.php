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

use App\Core\Location\Http\Controllers\API\V3\Admin\AddressController;
use App\Core\Location\Http\Controllers\API\V3\Admin\CityController;
use App\Core\Location\Http\Controllers\API\V3\Admin\CountryController;
use App\Core\Location\Http\Controllers\API\V3\Admin\ProvinceController;
use Illuminate\Support\Facades\Route;

// Route::prefix('address')->name('address.')->middleware('auth:api')->group(function () {
//    Route::get('/', [AddressController::class, 'index'])->name('index');
//    Route::get('/{id}', [AddressController::class, 'show'])->name('show');
//    Route::get('/key-val-list/{filed}', [AddressController::class, 'keyValList'])->name('keyValList');
//    Route::patch('/{id}', [AddressController::class, 'signal'])->name('signal');
//    Route::post('/', [AddressController::class, 'store'])->name('store');
//    Route::put('/{id}', [AddressController::class, 'update'])->name('update');
//    Route::delete('/{id}', [AddressController::class, 'delete'])->name('delete');
// });
// Route::prefix('city')->name('city.')->middleware('auth:api')->group(function () {
//    Route::get('/', [CityController::class, 'index'])->name('index');
//    Route::get('/{id}', [CityController::class, 'show'])->name('show');
//    Route::get('/key-val-list/{filed}', [CityController::class, 'keyValList'])->name('keyValList');
//    Route::patch('/{id}', [CityController::class, 'signal'])->name('signal');
//    Route::post('/', [CityController::class, 'store'])->name('store');
//    Route::put('/{id}', [CityController::class, 'update'])->name('update');
//    Route::delete('/{id}', [CityController::class, 'delete'])->name('delete');
// });
// Route::prefix('province')->name('province.')->middleware('auth:api')->group(function () {
//    Route::get('/', [ProvinceController::class, 'index'])->name('index');
//    Route::get('/{id}', [ProvinceController::class, 'show'])->name('show');
//    Route::get('/key-val-list/{filed}', [ProvinceController::class, 'keyValList'])->name('keyValList');
//    Route::patch('/{id}', [ProvinceController::class, 'signal'])->name('signal');
//    Route::post('/', [ProvinceController::class, 'store'])->name('store');
//    Route::put('/{id}', [ProvinceController::class, 'update'])->name('update');
//    Route::delete('/{id}', [ProvinceController::class, 'delete'])->name('delete');
// });
// Route::prefix('country')->name('country.')->middleware('auth:api')->group(function () {
//    Route::get('/', [CountryController::class, 'index'])->name('index');
//    Route::get('/{id}', [CountryController::class, 'show'])->name('show');
//    Route::get('/key-val-list/{filed}', [CountryController::class, 'keyValList'])->name('keyValList');
//    Route::patch('/{id}', [CountryController::class, 'signal'])->name('signal');
//    Route::post('/', [CountryController::class, 'store'])->name('store');
//    Route::put('/{id}', [CountryController::class, 'update'])->name('update');
//    Route::delete('/{id}', [CountryController::class, 'delete'])->name('delete');
// });
