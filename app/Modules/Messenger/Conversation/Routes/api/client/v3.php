<?php

use App\Modules\Messenger\Conversation\Http\Controllers\API\V3\Client\ConversationController;
use App\Modules\Messenger\Conversation\Http\Controllers\API\V3\Client\ConversationUserController;
use App\Modules\Messenger\Conversation\Http\Controllers\API\V3\Client\ConversationUserPivotController;
use Illuminate\Support\Facades\Route;

Route::prefix('conversation')->name('conversation.')->group(function () {
    Route::get('/', [ConversationController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [ConversationController::class, 'show'])->name('show');
    Route::patch('/{id}', [ConversationController::class, 'signal'])->name('signal')->middleware('auth:api');
});
Route::prefix('conversation-user')->name('conversation-user.')->group(function () {
    Route::get('/', [ConversationUserController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [ConversationUserController::class, 'show'])->name('show');
    Route::patch('/{id}', [ConversationUserController::class, 'signal'])->name('signal')->middleware('auth:api');
});
Route::prefix('conversation-user-pivot')->name('conversation-user-pivot.')->group(function () {
    Route::get('/', [ConversationUserPivotController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [ConversationUserPivotController::class, 'show'])->name('show');
    Route::patch('/{id}', [ConversationUserPivotController::class, 'signal'])->name('signal')->middleware('auth:api');
});