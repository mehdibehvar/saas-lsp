<?php

namespace Modules\Support\Listeners;


use Modules\Support\Events\TopicVerified;

final class MarkQuestionAsResolvedWhenReplyVerified
{
    public static function execute(TopicVerified $event): void
    {
        $event->reply->topic->resolve()->save();
    }
}
