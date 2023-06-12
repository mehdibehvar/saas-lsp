<?php

use Illuminate\Support\Facades\Route;
use App\Modules\Shop\Http\Controllers\ProductController;

Route::prefix('shop/product')->as('shop.product.')->group(function () {
    Route::get('list', [ProductController::class, "list"])->name('list');
    Route::get('add', [ProductController::class, 'add'])->name('add');
    Route::post('save', [ProductController::class, 'save'])->name('save');
    Route::get('{product}/edit', [ProductController::class, 'edit'])->name('edit');
    Route::post('{product}/delete', [ProductController::class, 'delete'])->name('delete');
    Route::post('images', [ProductController::class, 'images'])->name('images');
});
