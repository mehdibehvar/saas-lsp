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

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Http\Middleware\Authenticate;
use App\Http\Middleware\SpatieAuthorize;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::view('ckeditor', 'ckeditor');
// Route::view('lottory/start', 'lottory');
Route::view('uikit', 'uikit.index');
Route::view('charts', 'charts');

Route::get('/lottory/start', static function () {
    return view('lottory');
})->name('lottory.start');

Route::get('/onboarding', static function () {
    return view('pages.auth.new-onboarding');
})->name('onboarding');

Route::post('uikit-response', static function () {
    return JsonResponse::success('', [
        'html' => view('uikit.response')->render(),
    ]);
})->name('uikit.response');

Route::get('home', static function () {
    return view('home');
})->name('landing.home');

Route::get('lms/assessment/{id}/report', static function () {
    return view('modules.lms.enrollment.report');
})->name('lms.assessment.report');

Route::get('crm-static', static function () {
    return view('modules.crm-static.index');
})->name('crm-static');

Route::get('/chapters', static function () {
    return view('modules.me.enrollment.chapters.index');
});

Route::get('/maintenance-mode', static function () {
    return view('errors.maintenance-mode');
});

Route::view('/ui-widgets', 'widgets.index')->name('ui-widgets');
Route::view('/teacher-sale-details', 'widgets.teacherSale.index')->name('teacher-sale-details');
Route::view('/my-points/{id}', 'widgets.mypoints.index')->name('my-points');

Route::get('/ui-shortlinks', static function () {
    return view('modules.core.shortlinks-ui.modal');
});

Route::get('/lsp-public-routes', static function () {
    $has = Auth::user()->hasPosition([
        'developer',
        'dev_team_lead',
        'platform_owner',
        'system_admin',
    ]);

    if (!$has) {
        return response('', Response::HTTP_FORBIDDEN);
    }

    return view('status.public_routes');
})->middleware('auth:api')->name('status');

Route::get('/crm-manual-task-distribution', static function () {
    return view('_ui.crm-manual-task-distribution.index');
});

Route::view('/ui/monitoring', 'ui.monitoring.index')->name('ui.monitoring');

Route::middleware([Authenticate::class, SpatieAuthorize::class])
    ->prefix('phpunit-reports')
    ->group(function () {
        Route::get('', function () {
            $filePath = base_path('resources/views/phpunit-reports/index.html');

            if (file_exists($filePath)) {
                return response()->file($filePath);
            }

            abort(404);
        });

        Route::get('{path}/{filename?}', function ($path, $filename = null) {
            if (null === $filename) {
                $filePath = base_path("resources/views/phpunit-reports/{$path}");
            } else {
                $filePath = base_path("resources/views/phpunit-reports/{$path}/{$filename}");
            }

            if (file_exists($filePath)) {
                // بررسی فرمت فایل و ارسال به صورت مناسب
                $extension = pathinfo($filePath, PATHINFO_EXTENSION);

                if ($extension == 'css') {
                    return response()->file($filePath, ['Content-Type' => 'text/css']);
                } elseif ($extension == 'js') {
                    return response()->file($filePath, ['Content-Type' => 'application/javascript']);
                }

                return response()->file($filePath);
            }

            abort(404);
        });
    });
