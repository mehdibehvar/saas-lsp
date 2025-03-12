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
use App\Modules\CMS\Http\Controllers\API\V3\Admin\HookController;
use App\Modules\CMS\Http\Controllers\API\V3\Admin\PostController;
use App\Utilities\V3RoutesAdaptor;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

// TODO: This file will be deleted after completing the migration to the API server
Route::prefix('cms/post')
    ->middleware(['auth'])
    ->name('cms.post.')
    ->group(static function (): void {
        V3RoutesAdaptor::createRoute(
            method: 'GET',
            controllers: new V3RouteControllerCollection([
                new V3RouteControllerDTO(
                    PostController::class,
                    'show',
                    controllerMethodArgs: static function ($request) {
                        return [
                            $request->route('identifier'),
                            $request,
                            'id',
                        ];
                    },
                    v3Params: static function (Request $request) {
                        return [
                            'includes' => 'author,personas,categories,tags,mainCategory',
                        ];
                    }
                ),
            ]),
            url: '{identifier}/edit/{field?}',
            viewPath: 'modules.cms.post.form',
        )
            ->name('edit')
        ;
    })
;

Route::prefix('cms/hook')
    ->middleware(['auth'])
    ->name('cms.hook.')
    ->group(static function (): void {
        V3RoutesAdaptor::createRoute(
            method: 'GET',
            controllers: new V3RouteControllerCollection([
                new V3RouteControllerDTO(
                    controller: HookController::class,
                    controllerMethod: 'index',
                    v3Params: static function (Request $request) {
                        return [
                            'customFilters' => 'related-hooks',
                        ];
                    }
                ),
            ]),
            url: 'related-hooks',
            viewPath: 'modules.cms.post.partials._hooks-tab',
        )
            ->name('relatedHooks')
        ;
    });
