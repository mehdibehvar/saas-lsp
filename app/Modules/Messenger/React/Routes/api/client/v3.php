<?php

use App\Modules\Messenger\React\Http\Controllers\API\V3\Client\ReactionController;
use Illuminate\Support\Facades\Route;

Route::prefix('reaction')->name('reaction.')->group(function () {
    Route::get('/', [ReactionController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [ReactionController::class, 'show'])->name('show');
    Route::patch('/{id}', [ReactionController::class, 'signal'])->name('signal')->middleware('auth:api');
});