<?php

use App\Http\Controllers\API\V3\Client\StatsController;
use Illuminate\Support\Facades\Route;


Route::get('stats',[StatsController::class,'stats'])->name('stats');
