<?php

use Illuminate\Support\Facades\Route;
use App\Modules\Marketing\PromotionPosition\Http\Controllers\API\BannerPositionSlidesController;

Route::prefix('marketing/promotion-position')
    //->middleware('auth:sanctum')
    ->name('marketing.promotion-position.')
    ->group(function () {
        Route::get('{promotionPosition:slug}/banner/list', [BannerPositionSlidesController::class, "list"])->name('banner.list');
    });

