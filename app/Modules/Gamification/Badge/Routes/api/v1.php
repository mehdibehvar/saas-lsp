<?php

use Illuminate\Support\Facades\Route;
use App\Modules\Gamification\Badge\Http\Controllers\API\BadgeController;

Route::prefix('v1/badge')->group(function (){
    Route::get('',[BadgeController::class, 'list']);
    Route::get('{id}',[BadgeController::class, 'find']);
});
