<?php

use App\Core\General\Services\ResponseFactory\JsonResponse;
use Illuminate\Support\Facades\Route;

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

Route::get('crm-static', function () {
    return view('modules.crm-static.index');
})->name('crm-static');

Route::get('/chapters', function () {
    return view('modules.me.enrollment.chapters.index');
});


Route::get('/maintenance-mode', function () {
    return view('errors.maintenance-mode');
});
Route::get('/ui-widgets', function () {
    return view('widgets.index');
});
Route::get('/teacher-sale-details', function () {
    return view('widgets.teacherSale.index');
});
Route::get('/mypoints/{id}',function () {
    return view('widgets.mypoints.index');
});
