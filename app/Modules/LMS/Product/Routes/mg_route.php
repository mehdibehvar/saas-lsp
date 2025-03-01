<?php

use App\Modules\LMS\Product\Http\Controllers\API\V3\Admin\CertificationTemplateController;
use App\Utilities\V3RoutesAdaptor;
use Illuminate\Support\Facades\Route;

Route::prefix('lms/certification_template')
    ->middleware(['auth'])
    ->name('lms.product.certification_template.')
    ->group(static function (): void {
        V3RoutesAdaptor::createRoute(
            'GET',
            'list',
            CertificationTemplateController::class,
            'index',
            'modules.lms.certification_template.list',
            function () {

            }
        )
            ->name('list');

        Route::get('form', function () {
            return view('modules.lms.certification_template.form');
        })
            ->name('form');
    });