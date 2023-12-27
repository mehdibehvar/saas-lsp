<?php

use App\Core\Platform\EntitiesMap\Entities\Http\Controllers\API\V3\Client\EntitiesMapController;
use Illuminate\Support\Facades\Route;

Route::prefix('entities-map')->name('entities-map.')->group(function () {
    Route::get('/', [EntitiesMapController::class, 'index'])->name('index');
    Route::get('/{id}', [EntitiesMapController::class, 'show'])->name('show');
    Route::patch('/{id}', [EntitiesMapController::class, 'signal'])->name('signal')->middleware('auth:api');
});