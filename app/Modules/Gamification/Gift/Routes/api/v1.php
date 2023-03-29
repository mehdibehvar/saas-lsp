<?php

use Illuminate\Support\Facades\Route;
use App\Modules\Gamification\Gift\Http\Controllers\API\GiftController;

Route::prefix('v1/gift')->group(function (){
    Route::get('',[GiftController::class, 'list']);
    Route::get('{id}',[GiftController::class, 'find']);
});
