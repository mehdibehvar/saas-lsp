<?php

namespace App\Core\Notify\Providers;

use App\Core\Notify\Entities\EventNotification;
use App\Core\Notify\Entities\MassNotification;
use App\Core\Notify\Entities\SmsCodeConfig;
use App\Core\Notify\Policies\EventNotificationPolicy;
use App\Core\Notify\Policies\MassNotificationPolicy;
use App\Core\Notify\Policies\SmsCodePolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider;

class PolicyServiceProvider extends AuthServiceProvider
{
    protected $policies = [
        EventNotification::class => EventNotificationPolicy::class,
        MassNotification::class => MassNotificationPolicy::class,
        SmsCodeConfig::class => SmsCodePolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();
    }
}
