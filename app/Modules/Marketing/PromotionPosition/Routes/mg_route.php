<?php


use App\Modules\Marketing\PromotionPosition\Http\Controllers\API\V3\Client\PromotionPositionController;
use App\Utilities\V3RoutesAdaptor;
use Illuminate\Support\Facades\Route;


Route::prefix('marketing/promotion-position')
    ->middleware(['auth'])
    ->name('marketing.promotion-position.')
    ->group(static function (): void {
        V3RoutesAdaptor::createRoute(
            'GET',
            'list',
            PromotionPositionController::class,
            'index',
            'modules.marketing.promotion-position.list',
            function () {
                return [];
            }
        )
            ->name('list');
    });
