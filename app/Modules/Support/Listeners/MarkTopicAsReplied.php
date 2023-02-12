<?php

namespace App\Modules\Support\Listeners;

use App\Modules\Support\Events\TopicReplied;

final class MarkTopicAsReplied
{
    public static function handle(TopicReplied $event): void
    {
        $reply = $event->reply;

        $reply->topic->markAsReplied($reply)->save();
    }

}
