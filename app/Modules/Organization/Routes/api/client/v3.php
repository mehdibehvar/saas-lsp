<?php

use App\Modules\Organization\Http\Controllers\API\V3\Client\OrganizationResourceController;
use App\Modules\Organization\Http\Controllers\API\V3\Client\OrganizationController;
use Illuminate\Support\Facades\Route;

Route::prefix('organization-resource')->name('organization-resource.')->group(function () {
    Route::get('/', [OrganizationResourceController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [OrganizationResourceController::class, 'show'])->name('show');
    Route::patch('/{id}', [OrganizationResourceController::class, 'signal'])->name('signal')->middleware('auth:api');
});
Route::prefix('organization')->name('organization.')->group(function () {
    Route::get('/', [OrganizationController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [OrganizationController::class, 'show'])->name('show');
    Route::patch('/{id}', [OrganizationController::class, 'signal'])->name('signal')->middleware('auth:api');
});