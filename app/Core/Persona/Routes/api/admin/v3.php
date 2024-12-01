<?php

use App\Core\Persona\Http\Controllers\API\V3\Admin\PersonaController;
use Illuminate\Support\Facades\Route;

Route::prefix('persona')->name('persona.')->middleware('auth:api')->group(function () {
    Route::get('/', [PersonaController::class, 'index'])->name('index');
    Route::get('/key-val-list/{field}', [PersonaController::class, 'keyValList'])->name('keyValList');
    Route::get('/{id}/{field?}', [PersonaController::class, 'show'])->name('show');
    Route::patch('/{id}', [PersonaController::class, 'signal'])->name('signal');
    Route::post('/', [PersonaController::class, 'store'])->name('store');
    Route::put('/{id}', [PersonaController::class, 'update'])->name('update');
    Route::delete('/{id}', [PersonaController::class, 'delete'])->name('delete');
});