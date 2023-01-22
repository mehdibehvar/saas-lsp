<?php

namespace Modules\OKB\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider;
use Modules\OKB\Entities\OKBReply;
use Modules\OKB\Entities\OKBTopic;
use Modules\OKB\Policies\OKBReplyPolicy;
use Modules\OKB\Policies\OKBTopicPolicy;

class OKBPoliciesServiceProvider extends AuthServiceProvider
{
    protected $policies = [
        OKBTopic::class => OKBTopicPolicy::class,
        OKBReply::class => OKBReplyPolicy::class,
    ];

    public function boot()
    {
        $this->registerPolicies();
    }
}
