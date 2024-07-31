<?php

use App\Modules\Marketing\Campaign\Entities\Campaign;
use App\Modules\Marketing\Campaign\Http\Controllers\CampaignController;
use App\Modules\Marketing\Campaign\Http\Controllers\CampaignShortLinkController;
use Illuminate\Support\Facades\Route;

Route::prefix('marketing/campaign')
    ->name('marketing.campaign.')
    ->group(function () {
        Route::get('list', [CampaignController::class, 'list'])
            ->can('viewAny', Campaign::class)
            ->name('list');

        Route::get('add', [CampaignController::class, 'add'])
            ->can('create', Campaign::class)
            ->name('add');

        Route::post('add', [CampaignController::class, 'createOrUpdate'])
            ->can('create', Campaign::class)
            ->name('store');

        Route::get('{campaign}/edit', [CampaignController::class, 'edit'])
            ->can('update', 'campaign')
            ->name('edit');

        Route::put('{campaign}/edit', [CampaignController::class, 'createOrUpdate'])
            ->can('update', 'campaign')
            ->name('update');

        Route::delete('{campaign}/delete', [CampaignController::class, 'delete'])
            ->can('delete', 'campaign')
            ->name('delete');

        Route::put('{campaign}/toggle-active', [CampaignController::class, 'toggleActive'])
            ->can('update', 'campaign')
            ->name('toggleActive');

        Route::post('{campaign}/shortlinks', [CampaignShortLinkController::class, 'store'])
            ->can('update', 'campaign')
            ->name('shortLinksStore');

        Route::put('{campaign}/shortlinks', [CampaignShortLinkController::class, 'update'])
            ->can('update', 'campaign')
            ->name('shortLinksUpdate');
    });
