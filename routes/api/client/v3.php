<?php


use App\Http\Controllers\API\V3\Admin\StatsController;

Route::get('stats', StatsController::class)->name('client.v3.stats');



