<?php

use Illuminate\Support\Facades\Route;

use App\Modules\LMS\Assessment\Http\Controllers\Kata\PanelQuestionController as KataPanelQuestionController;
use App\Modules\LMS\Assessment\Http\Controllers\Kata\PanelAnswerSheetController as KataPanelAnswerSheetController;
use App\Modules\LMS\Assessment\Http\Controllers\Kata\UserAnswerSheetController as KataUserAnswerSheetController;
use App\Modules\LMS\Assessment\Http\Controllers\Quiz\PanelQuestionController as QuizPanelQuestionController;
use App\Modules\LMS\Assessment\Http\Controllers\Quiz\UserAnswerSheetController as QuizUserAnswerSheetController;
use App\Modules\LMS\Assessment\Http\Controllers\Form\PanelFormFieldController as FormPanelFormFieldController;
use App\Modules\LMS\Assessment\Http\Controllers\Form\UserFormFieldController as FormUserFormFieldController;
use App\Modules\LMS\Assessment\Http\Controllers\Certification\PanelCertificationController as CertificationPanelCertificationController;
use App\Modules\LMS\Assessment\Http\Controllers\Certification\UserCertificationController as CertificationUserCertificationController;

Route::prefix('lms/kata')->name('lms.kata.')->group(function () {
    Route::get('', [KataPanelQuestionController::class, 'index'])->name('list');
    Route::get('answer-sheets', [KataPanelQuestionController::class, 'answerSheets'])->name('answer-sheets');
    Route::get('item/{item_id}/question', [KataPanelQuestionController::class, 'form'])->name('form');
    Route::post('item/{item_id}/question/store', [KataPanelQuestionController::class, 'store'])->name('store');
    Route::post('item/{item_id}/question/update', [KataPanelQuestionController::class, 'update'])->name('update');

    Route::post('{kata_id}/answer', [KataUserAnswerSheetController::class, 'answer'])->name('store-answer');
    Route::get('{kata_id}/welcome', [KataUserAnswerSheetController::class, 'welcome'])->name('welcome');
});

Route::get('lms/quiz', [QuizPanelQuestionController::class, 'index'])->name('lms.quiz.list');
Route::prefix('lms/quiz/{item_id}')->name('lms.quiz.')->group(function () {
    Route::get('questions', [QuizPanelQuestionController::class, 'form'])->name('questions');
    Route::post('store-questions', [QuizPanelQuestionController::class, 'storeQuestion'])->name('store-questions');
    Route::post('store-question-options', [QuizPanelQuestionController::class, 'storeQuestionOptions'])->name('store-question-options');
    Route::get('welcome', [QuizPanelQuestionController::class, 'welcome'])->name('welcome');
    Route::get('question/{qid}', [QuizPanelQuestionController::class, 'screen'])->name('screen');
    Route::get('result', [QuizPanelQuestionController::class, 'result'])->name('result');
});


Route::prefix('lms/form/{item_id}')->name('lms.form.')->group(function () {
    Route::get('welcome', [FormUserFormFieldController::class, 'welcome'])->name('welcome');
    Route::get('field/{order}', [FormUserFormFieldController::class, 'getFormFields'])->name('form-fields');
    Route::post('field/{order}', [FormUserFormFieldController::class, 'saveFormData'])->name('store-form-fields');
    Route::get('finish', [FormUserFormFieldController::class, 'finish'])->name('finish');
});

Route::prefix('lms/certification/{product_slug}/assessment/')->name('lms.certification.')->group(function (){
    Route::get('intro', [CertificationUserCertificationController::class, 'intro'])->name('intro');
    Route::get('{step}/welcome', [CertificationUserCertificationController::class, 'welcome'])->name('welcome');
    Route::get('{step}/action', [CertificationUserCertificationController::class, 'action'])->name('action');
    Route::post('{step}/action', [CertificationUserCertificationController::class, 'save'])->name('save');
    Route::get('{step}/waiting', [CertificationUserCertificationController::class, 'waiting'])->name('waiting');
    Route::get('{step}/result', [CertificationUserCertificationController::class, 'result'])->name('result');
    Route::get('my-route', [CertificationUserCertificationController::class, 'myRoute'])->name('myRoute');
    Route::get('certification', [CertificationUserCertificationController::class, 'certification'])->name('certification');
    Route::get('contest-board', [CertificationUserCertificationController::class, 'contestBoard'])->name('contestBoard');
});
