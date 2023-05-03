<?php

use Illuminate\Support\Facades\Route;
use App\Core\Bank\Http\Controllers\API\V1\BankAccountController;
use App\Core\Bank\Http\Controllers\API\V1\BankController;

Route::get('/bank/list', [BankController::class, 'list'])->middleware('auth:sanctum');

Route::prefix('bank/account')->middleware('auth:sanctum')->group(function () {
    Route::get('list', [BankAccountController::class, 'list']);
    Route::post('create', [BankAccountController::class, 'create']);
    Route::get('{id}/edit', [BankAccountController::class, 'edit']);
    Route::post('{id}/update', [BankAccountController::class, 'update']);
    Route::post('{id}/delete', [BankAccountController::class, 'delete']);
});



