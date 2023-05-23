<?php

use App\Core\General\Services\ResponseFactory\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('tiny', function (){
    dd(
        DB::connection('sevenlearn')
            ->table('products')
            ->first()
    );
});

Route::view('uikit', 'uikit');
Route::view('charts', 'charts');

Route::post('uikit-response', function () {
    return JsonResponse::success('', ['html' => view('uikit-response')->render()]);
})->name('uikit.response');

Route::get('home', function () {
    return view('home');
})->name('landing.home');

Route::get('hlms/course/sreenb', function () {
    return view('modules.hlms.course.screenb');
})->name('hlms.course.screenb');


Route::get('lms/assessment/{id}/report', function () {
    return view('modules.lms.enrollment.report');
})->name('lms.assessment.report');
