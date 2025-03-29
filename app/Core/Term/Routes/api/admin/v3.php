<?php

use App\Core\Term\Http\Controllers\API\V3\Admin\TermController;
use Illuminate\Support\Facades\Route;

Route::prefix('term')->name('term.')->middleware('auth:api')->group(function () {
    Route::get('/', [TermController::class, 'index'])->name('index');
    Route::get('/key-val-list/{field}', [TermController::class, 'keyValList'])->name('keyValList');
    Route::get('/{id}/{field?}', [TermController::class, 'show'])->name('show');
    Route::patch('/{id}', [TermController::class, 'signal'])->name('signal');
    Route::post('/', [TermController::class, 'store'])->name('store');
    Route::put('/{id}', [TermController::class, 'update'])->name('update');
    Route::delete('/{id}', [TermController::class, 'delete'])->name('delete');
});
