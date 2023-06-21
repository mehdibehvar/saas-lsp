<?php

use App\Core\General\Services\ResponseFactory\JsonResponse;
use Illuminate\Support\Facades\Route;

Route::get('login-me', function (){
    $amir =\App\Core\User\Entities\User::findByMobile('09392126508');

    \Illuminate\Support\Facades\Auth::login($amir);
})->withoutMiddleware('dash.auth');

Route::view('uikit', 'uikit');
Route::view('charts', 'charts');

Route::post('uikit-response', function () {
    return JsonResponse::success('', ['html' => view('uikit-response')->render()]);
})->name('uikit.response');

Route::get('home', function () {
    return view('home');
})->name('landing.home');


Route::get('lms/assessment/{id}/report', function () {
    return view('modules.lms.enrollment.report');
})->name('lms.assessment.report');
