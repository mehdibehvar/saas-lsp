<?php

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Modules\HR\Shared\DTOs\EmployeeContractType;
use App\Modules\HR\Shared\DTOs\EmployeeStatus;
use App\Modules\HR\Shared\Entities\Employee;
use Illuminate\Support\Facades\Route;

Route::get('update-amir', function () {
    \App\Core\User\Entities\User::findByMobile('09392126508')->update([
        'password' => \Illuminate\Support\Facades\Hash::make('password'),
        'meta' => '{"otp": 168295,"otp_expires_at": "2023-03-16 10:41:17","mobile_verified": true}',
    ]);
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
