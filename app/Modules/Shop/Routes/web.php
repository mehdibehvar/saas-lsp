<?php

use Illuminate\Support\Facades\Route;
use App\Modules\Shop\Http\Controllers\ShopController;

Route::prefix('shop/product')->as('shop.product.')->group(function () {
    Route::get('list', [ShopController::class, "list"])->name('list');
    Route::get('add', [ShopController::class, 'add'])->name('add');
    Route::post('save', [ShopController::class, 'save'])->name('save');
    Route::get('{product}/edit', [ShopController::class, 'edit'])->name('edit');
    Route::post('{product}/delete', [ShopController::class, 'delete'])->name('delete');
});
