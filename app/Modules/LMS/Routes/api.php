<?php

use Illuminate\Support\Facades\Route;
use Modules\LMS\Http\Controllers\API\V1\ProductController;

Route::prefix('v1/lms/product')->group(function () {
    Route::post('save', [ProductController::class, 'save'])->name('api.lms.product.save');
});
