<?php

use App\Core\Location\Http\Controllers\API\V3\Client\AddressController;
use App\Core\Location\Http\Controllers\API\V3\Client\CityController;
use App\Core\Location\Http\Controllers\API\V3\Client\ProvinceController;
use App\Core\Location\Http\Controllers\API\V3\Client\CountryController;
use Illuminate\Support\Facades\Route;

Route::prefix('address')->name('address.')->group(function () {
    Route::get('/', [AddressController::class, 'index'])->name('index');
    Route::get('/{id}', [AddressController::class, 'show'])->name('show');
    Route::patch('/{id}', [AddressController::class, 'signal'])->name('signal')->middleware('auth:api');
});
Route::prefix('city')->name('city.')->group(function () {
    Route::get('/', [CityController::class, 'index'])->name('index');
    Route::get('/{id}', [CityController::class, 'show'])->name('show');
    Route::patch('/{id}', [CityController::class, 'signal'])->name('signal')->middleware('auth:api');
});
Route::prefix('province')->name('province.')->group(function () {
    Route::get('/', [ProvinceController::class, 'index'])->name('index');
    Route::get('/{id}', [ProvinceController::class, 'show'])->name('show');
    Route::patch('/{id}', [ProvinceController::class, 'signal'])->name('signal')->middleware('auth:api');
});
Route::prefix('country')->name('country.')->group(function () {
    Route::get('/', [CountryController::class, 'index'])->name('index');
    Route::get('/{id}', [CountryController::class, 'show'])->name('show');
    Route::patch('/{id}', [CountryController::class, 'signal'])->name('signal')->middleware('auth:api');
});