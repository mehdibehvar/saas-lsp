<?php

namespace App\Core\BI\Providers;

use App\Core\BI\Entities\Dashboard;
use App\Core\BI\Entities\Widget;
use App\Core\BI\Policies\DashboardPolicy;
use App\Core\BI\Policies\WidgetPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider;

class BIPoliciesServiceProvider extends AuthServiceProvider
{
    protected $policies = [
        Widget::class => WidgetPolicy::class,
        Dashboard::class => DashboardPolicy::class,
    ];

    public function boot()
    {
        $this->registerPolicies();
    }
}
