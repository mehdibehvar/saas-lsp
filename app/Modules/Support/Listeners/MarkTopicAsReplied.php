<?php

namespace Modules\Support\Listeners;

use App\Modules\Support\Models\Reply\Reply;
use Modules\Support\Events\TopicReplied;

final class MarkTopicAsReplied
{
    public static function handle(TopicReplied $event): void
    {
        $reply = $event->reply;
        if ($reply->topic->isResolved() || $reply->topic->isClosed()) {
            return;
        }

        $reply->topic->markAsReplied($reply)->save();
    }

}
