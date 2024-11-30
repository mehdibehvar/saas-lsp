<?php

//use App\Modules\SalesFlow\Cart\Http\Controllers\API\V3\Admin\CartItemController;
//use App\Modules\SalesFlow\Cart\Http\Controllers\API\V3\Admin\CartController;
//use App\Modules\SalesFlow\Cart\Http\Controllers\API\V3\Admin\AdditiveController;
//use App\Modules\SalesFlow\Cart\Http\Controllers\API\V3\Admin\CouponController;
//use Illuminate\Support\Facades\Route;

//Route::prefix('cart-item')->name('cart-item.')->middleware('auth:api')->group(function () {
//    Route::get('/', [CartItemController::class, 'index'])->name('index');
//    Route::get('/key-val-list/{field}', [CartItemController::class, 'keyValList'])->name('keyValList');
//    Route::get('/{id}/{field?}', [CartItemController::class, 'show'])->name('show');
//    Route::patch('/{id}', [CartItemController::class, 'signal'])->name('signal');
//    Route::post('/', [CartItemController::class, 'store'])->name('store');
//    Route::put('/{id}', [CartItemController::class, 'update'])->name('update');
//    Route::delete('/{id}', [CartItemController::class, 'delete'])->name('delete');
//});
//Route::prefix('cart')->name('cart.')->middleware('auth:api')->group(function () {
//    Route::get('/', [CartController::class, 'index'])->name('index');
//    Route::get('/key-val-list/{field}', [CartController::class, 'keyValList'])->name('keyValList');
//    Route::get('/{id}/{field?}', [CartController::class, 'show'])->name('show');
//    Route::patch('/{id}', [CartController::class, 'signal'])->name('signal');
//    Route::post('/', [CartController::class, 'store'])->name('store');
//    Route::put('/{id}', [CartController::class, 'update'])->name('update');
//    Route::delete('/{id}', [CartController::class, 'delete'])->name('delete');
//});
//Route::prefix('additive')->name('additive.')->middleware('auth:api')->group(function () {
//    Route::get('/', [AdditiveController::class, 'index'])->name('index');
//    Route::get('/key-val-list/{field}', [AdditiveController::class, 'keyValList'])->name('keyValList');
//    Route::get('/{id}/{field?}', [AdditiveController::class, 'show'])->name('show');
//    Route::patch('/{id}', [AdditiveController::class, 'signal'])->name('signal');
//    Route::post('/', [AdditiveController::class, 'store'])->name('store');
//    Route::put('/{id}', [AdditiveController::class, 'update'])->name('update');
//    Route::delete('/{id}', [AdditiveController::class, 'delete'])->name('delete');
//});
//Route::prefix('coupon')->name('coupon.')->middleware('auth:api')->group(function () {
//    Route::get('/', [CouponController::class, 'index'])->name('index');
//    Route::get('/key-val-list/{field}', [CouponController::class, 'keyValList'])->name('keyValList');
//    Route::get('/{id}/{field?}', [CouponController::class, 'show'])->name('show');
//    Route::patch('/{id}', [CouponController::class, 'signal'])->name('signal');
//    Route::post('/', [CouponController::class, 'store'])->name('store');
//    Route::put('/{id}', [CouponController::class, 'update'])->name('update');
//    Route::delete('/{id}', [CouponController::class, 'delete'])->name('delete');
//});
