<?php

use App\Modules\Messenger\Conversation\Http\Controllers\Api\V1\ConversationController as ConversationControllerV1;
use Illuminate\Support\Facades\Route;

/*Route::group([
    'prefix' => 'microservice',
    'as' => 'api.microservice.',
    'middleware' => 'microservice_auth',
], static function () {
    Route::post('conversations/{conversation}/users/attach', [ConversationUserController::class, 'attach']);
    Route::post('conversations/{conversation}/users/detach', [ConversationUserController::class, 'detach']);
    Route::resource('conversations', ConversationControllerMicroservice::class);
});*/

Route::group([
    'prefix' => 'v1/messenger',
    'as' => 'api.v1.',
    'middleware' => 'auth:sanctum',
], static function () {
    Route::resource('conversations', ConversationControllerV1::class)->only(['index']);
});
