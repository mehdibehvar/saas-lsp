<?php

use App\Core\General\Services\ResponseFactory\JsonResponse;
use Illuminate\Support\Facades\Route;

Route::get('a', function (){
    $product = \App\Modules\LMS\Product\Entities\Product::find(115);
    $user = \App\Core\User\Entities\User::find(124354);
    $enrollmentService = new \App\Modules\LMS\Enrollment\Services\EnrollmentService($product, $user, \App\Modules\LMS\Enrollment\Enums\EnrollmentType::Product);


    $enrollmentService->save();
})->withoutMiddleware('dash.auth');

Route::view('ckeditor', 'ckeditor');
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


Route::view('/ui-widgets','widgets.index')->name('ui-widgets');
Route::view('/teacher-sale-details','widgets.teacherSale.index')->name('teacher-sale-details');
Route::view('/my-points/{id}', 'widgets.mypoints.index')->name('my-points');


Route::get('/ui-shortlinks', function () {
    return view('modules.core.shortlinks-ui.modal');
});
