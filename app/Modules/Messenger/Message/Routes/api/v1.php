<?php

use App\Modules\Messenger\Message\Http\Controllers\Api\V1\MessageController;
use Illuminate\Support\Facades\Route;

Route::group([
    'prefix' => 'v1/messenger',
    'as' => 'api.v1.',
    'middleware' => 'auth:sanctum',
], static function () {
    Route::get('/messages/{conversation_id}', [MessageController::class, 'show']);
    Route::post('/messages/{conversation_id}', [MessageController::class, 'store']);
    Route::get('/messages/{conversation_id}/search', [MessageController::class, 'searchByText']);
    Route::get('/messages/{conversation_id}/search/{message_id}', [MessageController::class, 'searchById']);
    Route::get('messages/{conversation_id}/comments/{message_id}', [MessageController::class, 'comments']);
});
