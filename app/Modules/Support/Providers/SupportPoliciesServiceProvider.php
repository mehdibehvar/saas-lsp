<?php

namespace App\Modules\Support\Providers;

use App\Modules\Support\Entities\Community;
use App\Modules\Support\Policies\CommunityPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider;
use App\Modules\Support\Entities\Topic;
use App\Modules\Support\Policies\TopicPolicy;

class SupportPoliciesServiceProvider extends AuthServiceProvider
{
    protected $policies = [
        Topic::class => TopicPolicy::class,
        Community::class => CommunityPolicy::class,
    ];

    public function boot()
    {
        $this->registerPolicies();
    }
}
