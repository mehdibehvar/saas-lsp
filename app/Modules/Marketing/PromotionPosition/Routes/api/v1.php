<?php

use Illuminate\Support\Facades\Route;
use App\Modules\Marketing\PromotionPosition\Http\Controllers\API\BannerPositionSlidesController;

Route::prefix('marketing/banner-position')
    //->middleware('auth:sanctum')
    ->name('marketing.banner-position.')
    ->group(function () {
        Route::get('{bannerPosition:slug}/banner/list', [BannerPositionSlidesController::class, "list"])->name('banner.list');
    });

