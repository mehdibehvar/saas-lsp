<?php


use App\Modules\Marketing\PromotionPosition\Http\Controllers\API\V3\Client\BannerPositionController;
use App\Modules\Marketing\PromotionPosition\Http\Controllers\API\V3\Client\BannerPositionSlidesController;
use App\Utilities\V3RoutesAdaptor;
use Illuminate\Support\Facades\Route;


Route::prefix('marketing/banner-position')
    ->middleware(['auth'])
    ->name('marketing.banner-position.')
    ->group(static function (): void {
        V3RoutesAdaptor::createRoute(
            'GET',
            'list',
            BannerPositionController::class,
            'index',
            'modules.marketing.banner-position.list',
            function () {
                return [];
            }
        )
            ->name('list');
    });

Route::prefix('marketing/banner-position')
    ->middleware(['auth'])
    ->name('marketing.banner-position.banner.')
    ->group(static function (): void {
        V3RoutesAdaptor::createRoute(
            'GET',
            'banner/list',
            BannerPositionSlidesController::class,
            'index',
            'modules.marketing.banner-position.banner.list',
            function () {
                $filters = request()->all();

                if (request()->filled('s')) {
                    $search = request('s');
                    $filters['search'] .= "title:$search;";
                    $filters['searchFields'] .= "title:like;";
                }
                return $filters;
            }
        )
            ->name('list');
    });

