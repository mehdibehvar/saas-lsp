<?php

use Illuminate\Support\Facades\Route;
use App\Core\Location\Http\Controllers\API\V1\AddressController;
use App\Core\Location\Http\Controllers\API\V1\CityController;

Route::prefix('location/address')->middleware('auth:sanctum')->group(function () {
    Route::get('list', [AddressController::class, 'list']);
    Route::post('create', [AddressController::class, 'create']);
    Route::get('{id}/edit', [AddressController::class, 'edit']);
    Route::post('{id}/update', [AddressController::class, 'update']);
    Route::post('{id}/delete', [AddressController::class, 'delete']);
});

Route::prefix('location/city')->middleware('auth:sanctum')->group(function () {
    Route::get('/list', [CityController::class, 'list']);
});
