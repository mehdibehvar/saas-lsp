<?php
use Illuminate\Support\Facades\Route;
use App\Modules\LMS\Shared\Http\Controllers\LMSSearchController;

Route::get('v1/lms/search', [LMSSearchController::class, 'search']);
