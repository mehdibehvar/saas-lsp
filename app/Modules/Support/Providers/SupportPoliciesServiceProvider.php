<?php

namespace Modules\Support\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider;
use Modules\Support\Entities\Topic;
use Modules\Support\Policies\TopicPolicy;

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
