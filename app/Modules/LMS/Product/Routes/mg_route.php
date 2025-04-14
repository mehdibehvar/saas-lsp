<?php

use App\Collections\V3RouteControllerCollection;
use App\DTOs\V3RouteControllerDTO;
use App\Modules\LMS\Product\Http\Controllers\API\V3\Admin\CertificationController;
use App\Modules\LMS\Product\Http\Controllers\API\V3\Admin\CertificationTemplateController;
use App\Utilities\V3RoutesAdaptor;
use Illuminate\Support\Facades\Route;

Route::prefix('lms/certification_template')
    ->middleware(['auth'])
    ->name('lms.product.certification_template.')
    ->group(static function (): void {
        V3RoutesAdaptor::createRoute(
            method: 'GET',
            controllers: new V3RouteControllerCollection([
                new V3RouteControllerDTO(
                    CertificationTemplateController::class,
                    'index',
                    v3Params: static function () {
                        $params = [
                            'includes' => 'media',
                        ];
                        if (request('s')) {
                            $search = request('s');
                            $params['search'] = "title:$search;";
                            $params['searchFields'] = 'title:like;';
                            $params['searchJoin'] = 'and;';
                        }
                        return $params;
                    }
                )
            ]),
            url: '/list',
            viewPath: 'modules.lms.certification_template.list',
        )
            ->name('list');

        V3RoutesAdaptor::createRoute(
            method: 'GET',
            controllers: new V3RouteControllerCollection([
                new V3RouteControllerDTO(
                    CertificationTemplateController::class,
                    'show',
                    controllerMethodArgs: function ($request) {
                        return [
                            request()->route('identifier'),
                            $request,
                            "id",
                        ];
                    },
                    v3Params: static function () {
                        return [
                            'includes' => 'media',
                        ];
                    }
                )
            ]),
            url: '{identifier}/form',
            viewPath: 'modules.lms.certification_template.form',
        )
            ->name('edit');

        Route::get('form', function () {
            return view('modules.lms.certification_template.form');
        })
            ->name('create');
    });

Route::prefix('lms/certification')
    ->middleware(['auth'])
    ->name('lms.product.certification.')
    ->group(static function (): void {
        V3RoutesAdaptor::createRoute(
            method: 'GET',
            controllers: new V3RouteControllerCollection([
                new V3RouteControllerDTO(
                    CertificationController::class,
                    'index',
                    v3Params: static function (\Illuminate\Http\Request $request) {
                        $filter = (new \App\Services\FilterBuilderService)
                            ->includeRelation(['enrollment.user.media,enrollment.entity'])
                            ->addSort('id', 'desc');

                        if ($request->filled('s')) {
                            $search = $request->get('s');
                            $filter->hasRelatedWithSearchFilter('enrollment.user', 'mobile', $search)
                                ->hasRelatedWithSearchFilter('enrollment.user', 'email', $search)
                                ->hasRelatedWithSearchFilter('enrollment.user', 'real_name', $search)
                                ->hasRelatedWithSearchFilter('enrollment.user', 'display_name', $search);
                        }
                        if ($request->filled('pi')) {
                            [$table, $id] = explode(',', $request->pi);
                            $filter
                                ->hasRelatedWithComparisonFilter('enrollment', 'entity_id', '=', $id);
                        }
                        return $filter->getFilters();
                    }
                ),
                new V3RouteControllerDTO(
                    CertificationController::class,
                    'prepareForm',
                )
            ]),
            url: '/list',
            viewPath: 'modules.lms.certification.list',
        )
            ->name('list');

        V3RoutesAdaptor::createRoute(
            method: 'GET',
            controllers: new V3RouteControllerCollection([
                new V3RouteControllerDTO(
                    CertificationController::class,
                    'show',
                    controllerMethodArgs: function ($request) {
                        return [
                            request()->route('identifier'),
                            $request,
                            "id",
                        ];
                    },
                    v3Params: static function () {
                        return [
                            'includes' => 'enrollment.entity,enrollment.user',
                        ];
                    }
                ),
                new V3RouteControllerDTO(
                    CertificationController::class,
                    'prepareForm',
                )
            ]),
            url: '{identifier}/form',
            viewPath: 'modules.lms.certification.form',
        )
            ->name('edit');
    });