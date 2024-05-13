<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

use App\Core\General\Http\Controllers\AvailableForPurchaseController;
use App\Core\General\Http\Controllers\ClientCacheController;
use Illuminate\Support\Facades\Route;

Route::get('app/general/get-available-for-purchase', [AvailableForPurchaseController::class, 'getForSelect'])
    ->name('getAvailableForPurchase')
;

Route::post('client-cache-cleaner', [ClientCacheController::class, 'cleanCache'])
    ->name('client.cache.cleaner')
;
