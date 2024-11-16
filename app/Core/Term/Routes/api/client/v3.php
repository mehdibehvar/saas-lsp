<?php

use App\Core\Term\Http\Controllers\API\V3\Client\TermController;
use Illuminate\Support\Facades\Route;

Route::prefix('term')->name('term.')->group(function () {
    Route::get('/', [TermController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [TermController::class, 'show'])->name('show');
    Route::patch('/{id}', [TermController::class, 'signal'])->name('signal')->middleware('auth:api');
});