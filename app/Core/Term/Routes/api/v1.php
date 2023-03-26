<?php


use Illuminate\Support\Facades\Route;
use App\Core\Term\Http\Controllers\API\TermController;


Route::prefix('term')->group(function () {
    Route::get('', [TermController::class, 'list']);
    Route::get('{id}', [TermController::class, 'find']);
});
