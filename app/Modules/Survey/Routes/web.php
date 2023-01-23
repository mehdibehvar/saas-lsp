<?php

use Illuminate\Support\Facades\Route;
use Modules\Survey\Http\Controllers\SurveyController;

Route::prefix('app/survey')->name('survey.')->group(function () {
    Route::get('list', function () {
        return app_view('module.okb.topic.list');
    })->name('list');
});
