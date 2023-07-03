<?php

use App\Core\Bookmark\Entities\Bookmark;
use App\Core\Bookmark\Http\Controllers\BookmarkController;
use Illuminate\Support\Facades\Route;

Route::prefix('core/bookmark')
    ->name('core.bookmark.')
    ->group(function () {
        Route::post('mark', [BookmarkController::class, 'mark'])
            ->can('mark', Bookmark::class)
            ->name('mark');

        Route::post('unmark/{bookmark}', [BookmarkController::class, 'unmark'])
            ->can('unmark', 'bookmark')
            ->name('unmark');

        Route::post('update/{bookmark}', [BookmarkController::class, 'update'])
            ->can('update', 'bookmark')
            ->name('update');
    });
