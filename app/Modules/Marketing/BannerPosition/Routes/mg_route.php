<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

use App\Collections\V3RouteControllerCollection;
use App\DTOs\V3RouteControllerDTO;
use App\Modules\Marketing\BannerPosition\Http\Controllers\API\V3\Admin\BannerPositionController;
use App\Modules\Marketing\BannerPosition\Http\Controllers\API\V3\Client\BannerPositionSlidesController;
use App\Utilities\V3RoutesAdaptor;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::prefix('marketing/banner-position')
    ->middleware(['auth'])
    ->name('marketing.banner-position.')
    ->group(static function (): void {
        V3RoutesAdaptor::createRoute(
            method: 'GET',
            controllers: new V3RouteControllerCollection([
                new V3RouteControllerDTO(
                    controller: BannerPositionController::class,
                    controllerMethod: 'index'
                ),
            ]),
            url: 'list',
            viewPath: 'modules.marketing.banner-position.list',
        )
            ->name('list')
        ;
    })
;

Route::prefix('marketing/banner-position')
    ->middleware(['auth'])
    ->name('marketing.banner-position.banner.')
    ->group(static function (): void {
        V3RoutesAdaptor::createRoute(
            method: 'GET',
            controllers: new V3RouteControllerCollection([
                new V3RouteControllerDTO(
                    controller: BannerPositionSlidesController::class,
                    controllerMethod: 'index',
                    v3Params: function (Request $request) {
                        $filters = $request->all();
                        $filters['orderBy']  = 'sort_order';
                        $filters['sortedBy'] = 'asc';

                        if ($request->filled('s')) {
                            $search = $request->get('s');
                            $filters['search'] .= "title:{$search};";
                            $filters['searchFields'] .= 'title:like;';
                        }

                        return $filters;
                    }
                ),
                new V3RouteControllerDTO(
                    controller: BannerPositionController::class,
                    controllerMethod: 'show',
                    controllerMethodArgs: function ($request) {
                        return [
                            $request->route('id'),
                            $request,
                        ];
                    }
                ),
            ]),
            url: 'index/{id}',
            viewPath: 'modules.marketing.banner-position.slides.list',
        )
            ->name('list');
    });
