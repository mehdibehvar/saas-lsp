<?php

use App\Modules\Messenger\Conversation\Http\Controllers\API\V3\Admin\ConversationController;
use App\Modules\Messenger\Conversation\Http\Controllers\API\V3\Admin\ConversationUserController;
use App\Modules\Messenger\Conversation\Http\Controllers\API\V3\Admin\ConversationUserPivotController;
use Illuminate\Support\Facades\Route;

Route::prefix('conversation')->name('conversation.')->middleware('auth:api')->group(function () {
    Route::get('/', [ConversationController::class, 'index'])->name('index');
    Route::get('/{id}', [ConversationController::class, 'show'])->name('show');
    Route::get('/key-val-list/{filed}', [ConversationController::class, 'keyValList'])->name('keyValList');
    Route::patch('/{id}', [ConversationController::class, 'signal'])->name('signal');
    Route::post('/', [ConversationController::class, 'store'])->name('store');
    Route::put('/{id}', [ConversationController::class, 'update'])->name('update');
    Route::delete('/{id}', [ConversationController::class, 'delete'])->name('delete');
});
Route::prefix('conversation-user')->name('conversation-user.')->middleware('auth:api')->group(function () {
    Route::get('/', [ConversationUserController::class, 'index'])->name('index');
    Route::get('/{id}', [ConversationUserController::class, 'show'])->name('show');
    Route::get('/key-val-list/{filed}', [ConversationUserController::class, 'keyValList'])->name('keyValList');
    Route::patch('/{id}', [ConversationUserController::class, 'signal'])->name('signal');
    Route::post('/', [ConversationUserController::class, 'store'])->name('store');
    Route::put('/{id}', [ConversationUserController::class, 'update'])->name('update');
    Route::delete('/{id}', [ConversationUserController::class, 'delete'])->name('delete');
});
Route::prefix('conversation-user-pivot')->name('conversation-user-pivot.')->middleware('auth:api')->group(function () {
    Route::get('/', [ConversationUserPivotController::class, 'index'])->name('index');
    Route::get('/{id}', [ConversationUserPivotController::class, 'show'])->name('show');
    Route::get('/key-val-list/{filed}', [ConversationUserPivotController::class, 'keyValList'])->name('keyValList');
    Route::patch('/{id}', [ConversationUserPivotController::class, 'signal'])->name('signal');
    Route::post('/', [ConversationUserPivotController::class, 'store'])->name('store');
    Route::put('/{id}', [ConversationUserPivotController::class, 'update'])->name('update');
    Route::delete('/{id}', [ConversationUserPivotController::class, 'delete'])->name('delete');
});