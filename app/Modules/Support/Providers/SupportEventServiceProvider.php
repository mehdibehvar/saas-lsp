<?php

namespace App\Modules\Support\Providers;

use App\Modules\Support\Events\TopicCreated;
use App\Modules\Support\Events\ReplyCreated;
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
        TopicCreated::class => [SendTopicNotifications::class],
        ReplyCreated::class => [MarkTopicAsReplied::class, SendReplyNotifications::class],
        TopicVerified::class => [MarkTopicAsResolved::class, SendReplyVerifiedNotifications::class],
    ];
}
