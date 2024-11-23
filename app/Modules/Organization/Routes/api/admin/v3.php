<?php

use App\Modules\Organization\Http\Controllers\API\V3\Admin\OrganizationResourceController;
use App\Modules\Organization\Http\Controllers\API\V3\Admin\OrganizationController;
use Illuminate\Support\Facades\Route;

Route::prefix('organization-resource')->name('organization-resource.')->middleware('auth:api')->group(function () {
    Route::get('/', [OrganizationResourceController::class, 'index'])->name('index');
    Route::get('/key-val-list/{field}', [OrganizationResourceController::class, 'keyValList'])->name('keyValList');
    Route::get('/{id}/{field?}', [OrganizationResourceController::class, 'show'])->name('show');
    Route::patch('/{id}', [OrganizationResourceController::class, 'signal'])->name('signal');
    Route::post('/', [OrganizationResourceController::class, 'store'])->name('store');
    Route::put('/{id}', [OrganizationResourceController::class, 'update'])->name('update');
    Route::delete('/{id}', [OrganizationResourceController::class, 'delete'])->name('delete');
});
Route::prefix('organization')->name('organization.')->middleware('auth:api')->group(function () {
    Route::get('/', [OrganizationController::class, 'index'])->name('index');
    Route::get('/key-val-list/{field}', [OrganizationController::class, 'keyValList'])->name('keyValList');
    Route::get('/{id}/{field?}', [OrganizationController::class, 'show'])->name('show');
    Route::patch('/{id}', [OrganizationController::class, 'signal'])->name('signal');
    Route::post('/', [OrganizationController::class, 'store'])->name('store');
    Route::put('/{id}', [OrganizationController::class, 'update'])->name('update');
    Route::delete('/{id}', [OrganizationController::class, 'delete'])->name('delete');
});