<?php

use App\Modules\LMS\Product\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::prefix('lms/product')->middleware('auth')->group(function () {
    Route::get('list', [ProductController::class, 'list'])->name('lms.product.list');
    Route::get('add', [ProductController::class, 'add'])->name('lms.product.add');
    Route::get('{product:id}/edit', [ProductController::class, 'edit'])->name('lms.product.edit');
    Route::get('{slug}/editor', [ProductController::class, 'productItemsEditor'])->name('lms.product.editor');
    Route::get('{id}/payment_plans', function () {
        return app_view('module.lms.product.product-payment-plans');
    })->name('lms.product.payment.plans');
    Route::put('orders', [ProductController::class, 'updateOrders'])->name('lms.product.orders.update');
    Route::post('chapter', [ProductController::class, 'addChapter'])->name('lms.product.chapter.add');
});
