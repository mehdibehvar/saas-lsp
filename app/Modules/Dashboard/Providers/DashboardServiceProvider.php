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
use App\Modules\Dashboard\View\Widgets\LmsUserCourse;
use App\Modules\Dashboard\View\Widgets\StaticBanner;
use App\Modules\Dashboard\View\Widgets\SupportStats;
use App\Modules\Dashboard\View\Widgets\SupportSummary;
use App\Modules\Dashboard\View\Widgets\SwiperBanner;
use App\Modules\Dashboard\View\Widgets\TeacherCourses;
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

        Blade::components([
            'widget-manager' => WidgetManager::class,
            'business-insight' => BusinessInsight::class,
            'user-insight' => UserInsight::class,
            'collective-sales' => CollectiveSales::class,
            'crm-stats' => CrmStats::class,
            'user-and-leads' => UserAndLeads::class,
            'lms-stats' => LmsStats::class,
            'finance' => Finance::class,
            'customer-sale-times' => CustomerSaleTimes::class,
            'support-stats' => SupportStats::class,
            'hlms-stats' => HlmsStats::class,
            'hlms-user-courses' => HlmsUserCourses::class,
            'lms-user-course' => LmsUserCourse::class,
            'static-banner' => StaticBanner::class,
            'support-summary' => SupportSummary::class,
            'swiper-banner' => SwiperBanner::class,
            'teacher-courses' => TeacherCourses::class,
        ]);
    }

    public function register()
    {
        $this->app->register(RouteServiceProvider::class);
    }
}
