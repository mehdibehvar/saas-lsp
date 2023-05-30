<?php

use App\Core\Bookmark\Entities\Bookmark;
use App\Core\Bookmark\Http\Controllers\BookmarkController;
use Illuminate\Support\Facades\Route;

Route::post('core/bookmark', [BookmarkController::class, 'toggle'])
    ->can('toggle', Bookmark::class)
    ->name('core.bookmark.toggle');
