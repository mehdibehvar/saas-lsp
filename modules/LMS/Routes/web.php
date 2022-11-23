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

Route::prefix('lms')->group(function () {
    Route::prefix('product')->group(function () {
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
    Route::get('enrollments', function () {
        return app_view('module.lms.enrollments.list');
    })->name('lms-enrollments');
    Route::get('katas', function () {
        return app_view('module.lms.katas');
    })->name('lms-katas');
    Route::get('quizzes', function () {
        return app_view('module.lms.quizzes');
    })->name('lms-quizzes');
    Route::get('teachers', function () {
        return app_view('module.lms.teachers.list');
    })->name('lms-teachers');
    Route::get('mentors', function () {
        return app_view('module.lms.mentors.list');
    })->name('lms-mentors');
    Route::get('qc', function () {
        return app_view('module.lms.qc');
    })->name('lms-qc');
    Route::get('reviews', function () {
        return app_view('module.lms.reviews.list');
    })->name('lms-reviews');
    Route::get('documents', function () {
        return app_view('module.lms.documents');
    })->name('lms-documents');
    Route::get('reports', function () {
        return app_view('module.lms.reports');
    })->name('lms-reports');
    Route::get('setting', function () {
        return app_view('module.lms.setting');
    })->name('lms-setting');
});
