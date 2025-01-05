<?php

namespace App\Core\Notify\Providers;

use App\Core\Notify\Entities\EventNotifyConfig;
use App\Core\Notify\Entities\MassNotification;
use App\Core\Notify\Entities\SmsCodeConfig;
use App\Core\Notify\Policies\EventNotifyConfigPolicy;
use App\Core\Notify\Policies\MassNotificationPolicy;
use App\Core\Notify\Policies\SmsCodePolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider;

class PolicyServiceProvider extends AuthServiceProvider
{
    protected $policies = [
        EventNotifyConfig::class => EventNotifyConfigPolicy::class,
        MassNotification::class => MassNotificationPolicy::class,
        SmsCodeConfig::class => SmsCodePolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();
    }
}
