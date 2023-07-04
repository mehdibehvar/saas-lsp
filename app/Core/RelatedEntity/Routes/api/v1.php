<?php

use App\Core\RelatedEntity\Http\Controllers\API\RelatedEntityController;
use Illuminate\Support\Facades\Route;

Route::prefix('related-entities')->group(function () {
    Route::get('', [RelatedEntityController::class, 'find']);
    Route::post('', [RelatedEntityController::class, 'store']);
});
