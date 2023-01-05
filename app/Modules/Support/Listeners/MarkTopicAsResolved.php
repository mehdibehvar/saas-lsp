<?php

namespace Modules\Support\Listeners;


use Modules\Support\Events\TopicVerified;

final class MarkTopicAsResolved
{
    public static function handle(TopicVerified $event): void
    {
        $event->reply->topic->resolve($event->reply)->save();
    }
}
