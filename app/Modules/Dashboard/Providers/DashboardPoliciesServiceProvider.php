<?php

namespace App\Modules\Dashboard\Providers;

use App\Modules\Dashboard\Entities\Widget;
use App\Modules\Dashboard\Policies\WidgetPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider;

class DashboardPoliciesServiceProvider extends AuthServiceProvider
{
    protected $policies = [
        Widget::class => WidgetPolicy::class,
    ];

    public function boot()
    {
        $this->registerPolicies();
    }
}
