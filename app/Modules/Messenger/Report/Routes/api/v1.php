<?php

use App\Modules\Messenger\Report\Http\Controllers\Api\V1\ReportController;
use Illuminate\Support\Facades\Route;

Route::group([
    'prefix' => 'v1/messenger',
    'as' => 'api.v1.',
    'middleware' => 'auth:sanctum',
], static function () {
    Route::post('reports/{message}', [ReportController::class, 'store']);
});
