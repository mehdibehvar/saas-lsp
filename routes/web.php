<?php

use App\Core\General\Services\ResponseFactory\JsonResponse;
use Illuminate\Support\Facades\Route;

Route::get('/tiny', function () {
    dd(\App\Core\User\Facades\UserService::user());
});

Route::view('uikit', 'app.default.uikit');

Route::post('uikit-response', function () {
    return JsonResponse::success('', ['html' => view('app.default.uikit-response')->render()]);
})->name('uikit.response');









//FrontEnd URL
//after move routes in target module, delete routes
Route::prefix('app/frontend/survey')->name('frontend.survey.')->group(function () {

    Route::get('scores', function () {
        return app_view('module.survey.scores.form-editor');
    })->name('scores');

    Route::get('scoring', function () {
        return app_view('module.survey.scoring.form-editor');
    })->name('scoring');

});
