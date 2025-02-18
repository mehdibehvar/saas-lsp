<?php


use App\Modules\Marketing\PromotionPosition\Http\Controllers\API\V3\Client\BannerPositionController;
use App\Modules\Marketing\PromotionPosition\Http\Controllers\API\V3\Client\BannerPositionSlidesController;
use App\Utilities\V3RoutesAdaptor;
use Illuminate\Support\Facades\Route;


Route::prefix('marketing/promotion-position')
    ->middleware(['auth'])
    ->name('marketing.promotion-position.')
    ->group(static function (): void {
        V3RoutesAdaptor::createRoute(
            'GET',
            'list',
            BannerPositionController::class,
            'index',
            'modules.marketing.promotion-position.list',
            function () {
                return [];
            }
        )
            ->name('list');
    });

Route::prefix('marketing/promotion-position')
    ->middleware(['auth'])
    ->name('marketing.promotion-position.banner.')
    ->group(static function (): void {
        V3RoutesAdaptor::createRoute(
            'GET',
            'banner/list',
            BannerPositionSlidesController::class,
            'index',
            'modules.marketing.promotion-position.banner.list',
            function () {
                return [];
            }
        )
            ->name('list');
    });

