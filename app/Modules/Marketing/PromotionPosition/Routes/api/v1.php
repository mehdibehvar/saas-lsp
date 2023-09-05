<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Modules\Marketing\PromotionPosition\Http\Controllers\API\BannerContentController;

Route::prefix('marketing/promotion-position')
    //->middleware('auth:sanctum')
    ->name('marketing.promotion-position.')
    ->group(function () {
        Route::get('{promotionPosition:slug}/banner/list', [BannerContentController::class, "list"])->name('banner.list');
    });

