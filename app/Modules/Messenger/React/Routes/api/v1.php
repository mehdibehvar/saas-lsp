<?php

use App\Modules\Messenger\React\Http\Controllers\Api\V1\ReactController;
use Illuminate\Support\Facades\Route;

//
Route::group([
    'prefix' => 'v1/messenger',
    'as' => 'api.v1.',
    'middleware' => 'auth:sanctum',
], static function () {
    Route::post('reacts/{message}', [ReactController::class, 'store']);
    Route::delete('reacts/{message}', [ReactController::class, 'destroy']);
});
