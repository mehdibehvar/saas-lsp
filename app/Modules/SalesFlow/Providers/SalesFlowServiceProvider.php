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

namespace App\Modules\SalesFlow\Providers;

use App\Modules\SalesFlow\Cart\Commands\CouponGenerator;
use App\Modules\SalesFlow\Cart\Commands\RegisterTaskAbandonedCart;
use App\Modules\SalesFlow\Cart\Commands\UpdateFinalPriceOfCartItems;
use App\Modules\SalesFlow\Payment\Commands\ActivateSnapGateway;
use App\Modules\SalesFlow\Payment\Commands\CheckSnapPayments;
use App\Modules\SalesFlow\Payment\Commands\ReverifyUnpaidPayments;
use Illuminate\Support\ServiceProvider;
use TimoKoerber\LaravelOneTimeOperations\OneTimeOperationManager;

class SalesFlowServiceProvider extends ServiceProvider
{
    protected string $moduleName = 'SalesFlow';

    protected string $moduleNameLower = 'salesflow';

    public function boot(): void
    {
        $this->loadMigrationsFrom(module_path($this->moduleName, 'Cart/Database/Migrations'));
        $this->loadMigrationsFrom(module_path($this->moduleName, 'Payment/Database/Migrations'));
        $this->loadMigrationsFrom(module_path($this->moduleName, 'Receivable/Database/Migrations'));

        $this->mergeConfigFrom(module_path($this->moduleName, 'Payment/Config/config.php'), 'payment');
        $this->mergeConfigFrom(module_path($this->moduleName, 'Cart/Config/coupon.php'), 'coupon');

        $this->loadTranslationsFrom(module_path($this->moduleName, 'Payment/Resources/lang/'), 'payment');
        $this->loadTranslationsFrom(module_path($this->moduleName, 'Receivable/Resources/lang/'), 'receivable');
        $this->loadTranslationsFrom(module_path($this->moduleName, 'Cart/Resources/lang/'), 'cart');

        $this->commands([
            UpdateFinalPriceOfCartItems::class,
            CouponGenerator::class,
            ReverifyUnpaidPayments::class,
            ActivateSnapGateway::class,
            RegisterTaskAbandonedCart::class,
            CheckSnapPayments::class,
        ]);

        OneTimeOperationManager::loadOperationsFrom(module_path($this->moduleName, 'Cart/OneTimeOperations'));
    }

    public function register(): void
    {
        $this->app->register(SalesFlowRouteServiceProvider::class);
        $this->app->register(SalesFlowEventsServiceProvider::class);
        $this->app->register(SalesFlowPoliciesServiceProvider::class);
    }
}
