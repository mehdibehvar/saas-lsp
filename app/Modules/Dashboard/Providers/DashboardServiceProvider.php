<?php

namespace App\Modules\Dashboard\Providers;

use App\Modules\Dashboard\View\WidgetList;
use App\Modules\Dashboard\View\WidgetManager;
use App\Modules\Dashboard\View\Widgets\BusinessInsight;
use App\Modules\Dashboard\View\Widgets\CollectiveSales;
use App\Modules\Dashboard\View\Widgets\CrmStats;
use App\Modules\Dashboard\View\Widgets\CustomerSaleTimes;
use App\Modules\Dashboard\View\Widgets\Finance;
use App\Modules\Dashboard\View\Widgets\HlmsStats;
use App\Modules\Dashboard\View\Widgets\HlmsUserCourses;
use App\Modules\Dashboard\View\Widgets\LmsStats;
use App\Modules\Dashboard\View\Widgets\SupportStats;
use App\Modules\Dashboard\View\Widgets\UserAndLeads;
use App\Modules\Dashboard\View\Widgets\UserInsight;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class DashboardServiceProvider extends ServiceProvider
{
    protected string $moduleName = 'Dashboard';

    protected string $moduleNameLower = 'dashboard';

    public function boot()
    {
        $this->loadMigrationsFrom(module_path($this->moduleName, 'Database/Migrations'));

        Blade::component('widget-manager', WidgetManager::class);
        Blade::component('business-insight', BusinessInsight::class);
        Blade::component('user-insight', UserInsight::class);
        Blade::component('collective-sales', CollectiveSales::class);
        Blade::component('crm-stats', CrmStats::class);
        Blade::component('user-and-leads', UserAndLeads::class);
        Blade::component('lms-stats', LmsStats::class);
        Blade::component('finance', Finance::class);
        Blade::component('customer-sale-times', CustomerSaleTimes::class);
        Blade::component('support-stats', SupportStats::class);
        Blade::component('hlms-stats', HlmsStats::class);
        Blade::component('hlms-user-courses', HlmsUserCourses::class);
    }

    public function register()
    {
        $this->app->register(RouteServiceProvider::class);
    }
}
