<?php

namespace App\Modules\Support\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider;
use App\Modules\Support\Entities\Topic;
use App\Modules\Support\Policies\TopicPolicy;

class SupportPoliciesServiceProvider extends AuthServiceProvider
{
    protected $policies = [
        Topic::class => TopicPolicy::class
    ];

    public function boot()
    {
        $this->registerPolicies();
    }
}
