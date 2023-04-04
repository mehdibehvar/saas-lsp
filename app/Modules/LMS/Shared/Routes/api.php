<?php
use Illuminate\Support\Facades\Route;
use App\Modules\LMS\Shared\Http\Controllers\LMSSearchController;

Route::get('lms/search', [LMSSearchController::class, 'search']);
