<?php

use App\Modules\Messenger\React\Http\Controllers\API\V3\Admin\ReactionController;
use Illuminate\Support\Facades\Route;

Route::prefix('reaction')->name('reaction.')->middleware('auth:api')->group(function () {
    Route::get('/', [ReactionController::class, 'index'])->name('index');
    Route::get('/key-val-list/{field}', [ReactionController::class, 'keyValList'])->name('keyValList');
    Route::get('/{id}/{field?}', [ReactionController::class, 'show'])->name('show');
    Route::patch('/{id}', [ReactionController::class, 'signal'])->name('signal');
    Route::post('/', [ReactionController::class, 'store'])->name('store');
    Route::put('/{id}', [ReactionController::class, 'update'])->name('update');
    Route::delete('/{id}', [ReactionController::class, 'delete'])->name('delete');
});