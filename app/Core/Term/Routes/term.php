<?php

use App\Core\Term\Http\Controllers\TermController;
use Illuminate\Support\Facades\Route;

Route::prefix('app/core/term')->name('core.term.')->group(function () {
    Route::get('list', [TermController::class, 'list'])->name('list');

    Route::post('create', [TermController::class, 'create'])->name('create');

    Route::get('{term}/edit', [TermController::class, 'edit'])->name('edit');
    Route::post('{term}/update', [TermController::class, 'update'])->name('update');


    Route::post('{term}/delete', [TermController::class, 'delete'])->name('delete');
});
