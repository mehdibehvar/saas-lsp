<?php

use App\Core\General\Services\ResponseFactory\JsonResponse;
use Illuminate\Support\Facades\Route;

Route::get('/tiny', function () {
//    dd(has_access('menu', 'core'));
});

Route::view('uikit', 'app.default.uikit');

Route::post('uikit-response', function () {
    return JsonResponse::success('', ['html' => view('app.default.uikit-response')->render()]);
})->name('uikit.response');
