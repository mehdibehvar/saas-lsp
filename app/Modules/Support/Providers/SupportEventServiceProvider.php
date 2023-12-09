<?php

namespace App\Modules\Support\Providers;

use App\Modules\Support\Events\TopicCreated;
use App\Modules\Support\Events\ReplyCreated;
use App\Modules\Support\Events\TopicVerified;
use App\Modules\Support\Listeners\MarkTopicAsReplied;
use App\Modules\Support\Listeners\MarkTopicAsResolved;
use App\Modules\Support\Listeners\SendReplyCreationNotifications;
use App\Modules\Support\Listeners\SendTopicCreationNotifications;
use Illuminate\Foundation\Support\Providers\EventServiceProvider;

class SupportEventServiceProvider extends EventServiceProvider
{
    protected $listen = [
        TopicCreated::class => [SendTopicCreationNotifications::class],
        ReplyCreated::class => [MarkTopicAsReplied::class, SendReplyCreationNotifications::class],
        TopicVerified::class => [MarkTopicAsResolved::class],
    ];
}
