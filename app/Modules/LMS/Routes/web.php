<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::prefix('lms')->group(function() {
    Route::get('/', 'LMSController@index');
});

Route::prefix('lms/product')->group(function () {
    Route::get('list', function () {
        return app_view('module.lms.product.list');
    })->name('lms-product-list');
    Route::get('add', function () {
        return app_view('module.lms.product.form-add-edit');
    })->name('lms-product-add');
    Route::get('{id}/edit', function () {
        return app_view('module.lms.product.form-add-edit');
    })->name('lms-product-edit');
    Route::get('{id}/editor', function () {
        return app_view('module.lms.product.product-editor');
    })->name('lms-product-editor');
    Route::get('{id}/payment_plans', function () {
        return app_view('module.lms.product.product-payment-plans');
    })->name('lms-product-payment-plans');
});

Route::prefix('lms/enrollment')->group(function () {
    Route::get('list', function () {
        return app_view('module.lms.enrollment.list');
    })->name('lms-enrollment-list');
});

Route::prefix('lms/kata')->group(function () {
    Route::get('list', function () {
        return app_view('module.lms.kata.list');
    })->name('lms-kata-list');
});

Route::prefix('lms/quiz')->group(function () {
    Route::get('list', function () {
        return app_view('module.lms.quiz.list');
    })->name('lms-quiz-list');
});

Route::prefix('lms/teacher')->group(function () {
    Route::get('list', function () {
        return app_view('module.lms.teacher.list');
    })->name('lms-teacher-list');
});

Route::prefix('lms/mentor')->group(function () {
    Route::get('list', function () {
        return app_view('module.lms.mentor.list');
    })->name('lms-mentor-list');
});

Route::prefix('lms/qc')->group(function () {
    Route::get('list', function () {
        return app_view('module.lms.qc.list');
    })->name('lms-qc-list');
});

Route::prefix('lms/review')->group(function () {
    Route::get('list', function () {
        return app_view('module.lms.review.list');
    })->name('lms-review-list');
});

Route::prefix('lms/document')->group(function () {
    Route::get('list', function () {
        return app_view('module.lms.document.list');
    })->name('lms-document-list');
});

Route::prefix('lms')->group(function () {
    Route::get('reports', function () {
        return app_view('module.lms.reports');
    })->name('lms-reports');
    Route::get('setting', function () {
        return app_view('module.lms.setting');
    })->name('lms-setting');
});
