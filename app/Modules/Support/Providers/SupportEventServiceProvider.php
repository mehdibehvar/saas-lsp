<?php

namespace Modules\Support\Providers;

use Modules\Support\Events\TopicStored;
use Modules\Support\Events\TopicReplied;
use Modules\Support\Events\TopicVerified;
use Modules\Support\Listeners\MarkQuestionAsResolvedWhenReplyVerified;
use Modules\Support\Listeners\MarkTopicAsReplied;
use Modules\Support\Listeners\SendReplyNotifications;
use Modules\Support\Listeners\SendReplyVerifiedNotifications;
use Modules\Support\Listeners\SendTopicNotifications;
use Illuminate\Foundation\Support\Providers\EventServiceProvider;

class SupportEventServiceProvider extends EventServiceProvider
{
    protected $listen = [
        TopicStored::class => [SendTopicNotifications::class],
        TopicReplied::class => [MarkTopicAsReplied::class, SendReplyNotifications::class],
        TopicVerified::class => [MarkQuestionAsResolvedWhenReplyVerified::class, SendReplyVerifiedNotifications::class],
    ];
}
