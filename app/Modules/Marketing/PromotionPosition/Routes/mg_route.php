<?php


use App\Collections\V3RouteControllerCollection;
use App\DTOs\V3RouteControllerDTO;
use App\Modules\Marketing\PromotionPosition\Http\Controllers\API\V3\Client\BannerPositionController;
use App\Modules\Marketing\PromotionPosition\Http\Controllers\API\V3\Client\BannerPositionSlidesController;
use App\Utilities\V3RoutesAdaptor;
use Illuminate\Support\Facades\Route;


Route::prefix('marketing/banner-position')
    ->middleware(['auth'])
    ->name('marketing.banner-position.')
    ->group(static function (): void {
        V3RoutesAdaptor::createRoute(
            method: 'GET',
            controllers: new V3RouteControllerCollection([
                new V3RouteControllerDTO(
                    BannerPositionController::class,
                    'index',
                ),
            ]),
            url: 'list',
            viewPath: 'modules.marketing.banner-position.list',
            v3Params: function () {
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
            controllers: new V3RouteControllerCollection([
                new V3RouteControllerDTO(
                    controller: BannerPositionController::class,
                    controllerMethod: 'show',
                    controllerParams: function() {
                        return [
                            request()->route('id'),
                            request()
                        ];
                    }
                ),
                new V3RouteControllerDTO(
                    controller: BannerPositionSlidesController::class,
                    controllerMethod: 'index',
                )
            ]),
            url: 'index/{id}',
            viewPath: 'modules.marketing.banner-position.banner.list',
            v3Params: function () {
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

