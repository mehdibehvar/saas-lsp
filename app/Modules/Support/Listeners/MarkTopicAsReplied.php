<?php

namespace App\Modules\Support\Listeners;

use App\Modules\Support\Events\ReplyCreated;

final class MarkTopicAsReplied
{
    public static function handle(ReplyCreated $event): void
    {
        $reply = $event->reply;

        $reply->topic->markAsReplied($reply)->save();
    }

}
