<?php

use App\Modules\Marketing\Campaign\Http\Controllers\API\CampaignController;
use Illuminate\Support\Facades\Route;

Route::get('primary-campaign', [CampaignController::class, 'primaryCampaign'])
    ->name('api.primary.campaign')
    ->middleware("response.cache:".auth('sanctum')->id().','.'60');
