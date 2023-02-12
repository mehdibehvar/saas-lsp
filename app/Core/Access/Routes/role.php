<?php

use Illuminate\Support\Facades\Route;
use App\Core\Access\Http\Controllers\RoleController;

Route::prefix('app/core/role')->group(function () {
    Route::get('list', [RoleController::class, 'list'])->name('core.role.list');
    Route::get('{role:name_en}/edit', [RoleController::class, 'edit'])->name('core.role.edit');
    Route::put('{role:name_en}/edit', [RoleController::class, 'update'])->name('core.role.update');
});
