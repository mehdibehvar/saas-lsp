<?php

use App\Core\Bookmark\Entities\Bookmark;
use App\Core\Bookmark\Http\Controllers\BookmarkController;
use Illuminate\Support\Facades\Route;

Route::post('core/bookmark/mark', [BookmarkController::class, 'mark'])
    ->can('mark', Bookmark::class)
    ->name('core.bookmark.mark');

Route::post('core/bookmark/unmark/{bookmark}', [BookmarkController::class, 'unmark'])
    ->can('unmark', 'bookmark')
    ->name('core.bookmark.unmark');
