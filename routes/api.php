<?php

use App\Http\Controllers\API\V3\Client\StatsController;
//use App\Http\Controllers\API\V3\Admin\StatsController as AdminStatsController;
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
Route::get('client/v3/stats',StatsController::class)->name('client.v3.stats');
//Route::get('admin/v3/stats',AdminStatsController::class)->name('admin.v3.stats');
