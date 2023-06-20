<?php

use Illuminate\Support\Facades\Route;
use App\Core\Persona\Http\Controllers\API\PersonaController;

Route::prefix('persona')->group(function (){
    Route::get('/', [PersonaController::class, 'list']);
    Route::get('{persona:id}', [PersonaController::class, 'find']);
});
