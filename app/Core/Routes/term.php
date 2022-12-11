<?php

use Illuminate\Support\Facades\Route;


Route::prefix('app/core/term')->name('core.term.')->group(function () {
    Route::get('list', [\Core\Term\Http\Controllers\TermController::class, 'list'])->name('list');

    Route::post('create', [\Core\Term\Http\Controllers\TermController::class, 'create'])->name('create');
});
