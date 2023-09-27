<?php

namespace App\Core\BI\Providers;

use App\Core\BI\View\DashboardSelector;
use App\Core\BI\View\WidgetManager;
use App\Core\BI\View\Widgets\BusinessInsight;
use App\Core\BI\View\Widgets\CollectiveSales;
use App\Core\BI\View\Widgets\CrmStats;
use App\Core\BI\View\Widgets\CustomerSaleTimes;
use App\Core\BI\View\Widgets\Finance;
use App\Core\BI\View\Widgets\HlmsStats;
use App\Core\BI\View\Widgets\HlmsUserCourses;
use App\Core\BI\View\Widgets\LmsStats;
use App\Core\BI\View\Widgets\LmsUserCourse;
use App\Core\BI\View\Widgets\StaticBanner;
use App\Core\BI\View\Widgets\SupportStats;
use App\Core\BI\View\Widgets\SupportSummary;
use App\Core\BI\View\Widgets\SwiperBanner;
use App\Core\BI\View\Widgets\TeacherCourses;
use App\Core\BI\View\Widgets\UserAndLeads;
use App\Core\BI\View\Widgets\UserInsight;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class BIServiceProvider extends ServiceProvider
{
    protected string $moduleName = 'Dashboard';

    protected string $moduleNameLower = 'dashboard';

    public function boot()
    {
        $this->loadMigrationsFrom(core_path('BI/Database/Migrations'));

        Blade::components([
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
            'dashboard-selector' => DashboardSelector::class,
        ]);
    }

    public function register()
    {
        $this->app->register(BIRouteServiceProvider::class);
        $this->app->register(BIPoliciesServiceProvider::class);
    }
}
