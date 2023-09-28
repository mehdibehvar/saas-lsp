<?php

namespace App\Modules\Support\Providers;

use App\Modules\Support\Entities\Community;
use App\Modules\Support\Entities\Reply;
use App\Modules\Support\Policies\CommunityPolicy;
use App\Modules\Support\Policies\ReplyPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider;
use App\Modules\Support\Entities\Topic;
use App\Modules\Support\Policies\TopicPolicy;

class SupportPoliciesServiceProvider extends AuthServiceProvider
{
    protected $policies = [
        Topic::class => TopicPolicy::class,
        Community::class => CommunityPolicy::class,
        Reply::class => ReplyPolicy::class,
    ];

    public function boot()
    {
        $this->registerPolicies();
    }
}
