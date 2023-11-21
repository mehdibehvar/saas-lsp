<?php

use App\Http\Controllers\TestController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/
Route::get('/test-transformer', [TestController::class, "getFirst"]);
Route::get('/test-transformer/list', [TestController::class, "list"]);

Route::prefix('')
    ->group(function () {
        Route::fallback(function () {
            return response()->json(
                [
                    'message' => 'Resource not found.',
                    'status' => 404,
                ],
                404);
        });
    });
