<?php

use App\Core\Persona\Http\Controllers\API\V3\Client\PersonaController;
use Illuminate\Support\Facades\Route;

Route::prefix('persona')->name('persona.')->group(function () {
    Route::get('/', [PersonaController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [PersonaController::class, 'show'])->name('show');
    Route::patch('/{id}', [PersonaController::class, 'signal'])->name('signal')->middleware('auth:api');
});