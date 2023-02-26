<?php

namespace App\Modules\OKB\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider;
use App\Modules\OKB\Entities\OKBReply;
use App\Modules\OKB\Entities\OKBTopic;
use App\Modules\OKB\Policies\OKBReplyPolicy;
use App\Modules\OKB\Policies\OKBTopicPolicy;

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
