<?php

use Illuminate\Support\Facades\Route;
use App\Core\Notify\Http\Controllers\API\V1\Client\NotificationController;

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

Route::controller(NotificationController::class)
    ->group(function (): void {
        Route::patch('/{notificationUserId}/set-as-read', 'read');
        Route::patch('/set-all-as-read', 'readAll');
        Route::get('/', 'index');
    })
;
