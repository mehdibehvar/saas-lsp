<?php

namespace App\Core\AutoAction\Providers;

use App\Core\AutoAction\Entities\AutoAction;
use App\Core\AutoAction\Policies\AutoActionPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider;

class AutoActionPoliciesServiceProvider extends AuthServiceProvider
{
    protected $policies = [
        AutoAction::class => AutoActionPolicy::class,
    ];

    public function boot()
    {
        $this->registerPolicies();
    }
}
