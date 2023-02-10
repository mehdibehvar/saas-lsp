<?php

namespace App\Modules\Support\Providers;

use App\Modules\Support\Events\TopicStored;
use App\Modules\Support\Events\TopicReplied;
use App\Modules\Support\Events\TopicVerified;
use App\Modules\Support\Listeners\MarkTopicAsReplied;
use App\Modules\Support\Listeners\MarkTopicAsResolved;
use App\Modules\Support\Listeners\SendReplyNotifications;
use App\Modules\Support\Listeners\SendReplyVerifiedNotifications;
use App\Modules\Support\Listeners\SendTopicNotifications;
use Illuminate\Foundation\Support\Providers\EventServiceProvider;

class SupportEventServiceProvider extends EventServiceProvider
{
    protected $listen = [
        TopicStored::class => [SendTopicNotifications::class],
        TopicReplied::class => [MarkTopicAsReplied::class, SendReplyNotifications::class],
        TopicVerified::class => [MarkTopicAsResolved::class, SendReplyVerifiedNotifications::class],
    ];
}
