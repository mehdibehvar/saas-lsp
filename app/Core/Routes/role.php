<?php

use Illuminate\Support\Facades\Route;
use Core\Access\Http\Controllers\RoleController;

Route::prefix('core/role')->group(function () {
    Route::get('list', [RoleController::class, 'list'])->name('core-role-list');
    Route::get('{id}/edit', [RoleController::class, 'edit'])->name('core-role-edit');
});
