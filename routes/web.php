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




//Front Routes
Route::get('survey/{id}', function () {
    return front_view('pages.survey.form');
})->name('front.survey.form');
