<?php

namespace App\Modules\SalesFlow\Providers;

use App\Modules\SalesFlow\Cart\Commands\CouponGenerator;
use App\Modules\SalesFlow\Cart\Commands\UpdateFinalPriceOfCartItems;
use App\Modules\SalesFlow\Payment\Commands\CancelSnapPayment;
use App\Modules\SalesFlow\Payment\Commands\ReverifyUnpaidPayments;
use App\Modules\SalesFlow\Payment\Commands\UpdateSnapPayment;
use Illuminate\Support\ServiceProvider;
use TimoKoerber\LaravelOneTimeOperations\OneTimeOperationManager;

class SalesFlowServiceProvider extends ServiceProvider
{
    protected string $moduleName = 'SalesFlow';

    protected string $moduleNameLower = 'salesflow';

    public function boot()
    {
        $this->loadMigrationsFrom(module_path($this->moduleName, 'Cart/Database/Migrations'));
        $this->loadMigrationsFrom(module_path($this->moduleName, 'Payment/Database/Migrations'));

        $this->mergeConfigFrom(module_path($this->moduleName, 'Payment/Config/config.php'), 'payment');
        $this->mergeConfigFrom(module_path($this->moduleName, 'Cart/Config/coupon.php'), 'coupon');

        $this->commands([
            UpdateFinalPriceOfCartItems::class,
            CouponGenerator::class,
            ReverifyUnpaidPayments::class,
        ]);

        OneTimeOperationManager::loadOperationsFrom(module_path($this->moduleName, 'Cart/OneTimeOperations'));
    }

    public function register()
    {
        $this->app->register(SalesFlowRouteServiceProvider::class);
        $this->app->register(SalesFlowEventsServiceProvider::class);
        $this->app->register(SalesFlowPoliciesServiceProvider::class);
    }
}
