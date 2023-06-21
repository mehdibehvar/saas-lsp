<?php

use App\Core\Translator\Http\Controllers\TranslatorController;
use Illuminate\Support\Facades\Route;

Route::post('core/translate', [TranslatorController::class, 'translate'])
    ->name('core.translate');
