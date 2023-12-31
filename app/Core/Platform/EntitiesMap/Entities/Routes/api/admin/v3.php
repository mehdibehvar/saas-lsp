<?php

use App\Core\Platform\EntitiesMap\Entities\Http\Controllers\API\V3\Admin\EntitiesMapController;
use Illuminate\Support\Facades\Route;

Route::prefix('entities-map')->name('entities-map.')->middleware('auth:api')->group(function () {
    Route::get('/', [EntitiesMapController::class, 'index'])->name('index');
    Route::get('/{id}', [EntitiesMapController::class, 'show'])->name('show');
    Route::get('/key-val-list/{filed}', [EntitiesMapController::class, 'keyValList'])->name('keyValList');
    Route::patch('/{id}', [EntitiesMapController::class, 'signal'])->name('signal');
    Route::post('/', [EntitiesMapController::class, 'store'])->name('store');
    Route::put('/{id}', [EntitiesMapController::class, 'update'])->name('update');
    Route::delete('/{id}', [EntitiesMapController::class, 'delete'])->name('delete');
});