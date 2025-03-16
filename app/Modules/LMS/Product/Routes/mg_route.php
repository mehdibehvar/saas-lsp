<?php

use App\Collections\V3RouteControllerCollection;
use App\DTOs\V3RouteControllerDTO;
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