<?php

use Core\Persona\Http\Controllers\Persona\CreatePersonaController;
use Core\Persona\Http\Controllers\Persona\DeletePersonaController;
use Core\Persona\Http\Controllers\Persona\EditPersonaController;
use Core\Persona\Http\Controllers\Persona\PersonasController;
use Illuminate\Support\Facades\Route;

Route::prefix('app/personas')->group(function () {
    Route::get('', [PersonasController::class, 'list'])
        ->name('personas');

    Route::view('create', 'Core::persona.create')
        ->name('persona.create');
    Route::post('create', [CreatePersonaController::class, 'store'])
        ->name('persona.store');

    Route::get('edit/{id}', [EditPersonaController::class, 'editForm'])
        ->name('persona.edit');
    Route::post('update/{id}', [EditPersonaController::class, 'update'])
        ->name('persona.update');

    Route::post('delete/{id}', [DeletePersonaController::class, 'delete'])
        ->name('persona.delete');
    Route::post('delete/multiple', [DeletePersonaController::class, 'multipleDelete'])
        ->name('persona.delete.multiple');
});
