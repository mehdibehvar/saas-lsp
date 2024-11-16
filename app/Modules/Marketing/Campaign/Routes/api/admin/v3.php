<?php

use App\Modules\Marketing\Campaign\Http\Controllers\API\V3\Admin\CampaignController;
use Illuminate\Support\Facades\Route;

Route::prefix('campaign')->name('campaign.')->middleware('auth:api')->group(function () {
    Route::get('/', [CampaignController::class, 'index'])->name('index');
    Route::get('/{id}/{field?}', [CampaignController::class, 'show'])->name('show');
    Route::get('/{id}/short-links', [CampaignController::class, 'shortLinks'])->name('short-links');
    Route::get('/key-val-list/{field}', [CampaignController::class, 'keyValList'])->name('keyValList');
    Route::patch('/{id}', [CampaignController::class, 'signal'])->name('signal');
    Route::post('/', [CampaignController::class, 'store'])->name('store');
    Route::put('/{id}', [CampaignController::class, 'update'])->name('update');
    Route::delete('/{id}', [CampaignController::class, 'delete'])->name('delete');
});
