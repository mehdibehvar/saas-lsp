<?php

namespace Modules\Support\Listeners;

use App\Utilities\Validation;
use Modules\Support\Entities\Reply;
use Modules\Support\Events\TopicReplied;
use Modules\User\Entities\User;

final class SendReplyNotifications
{
    const DELAY_MINS = 5;

    public static function handle(TopicReplied $event)
    {
        $reply = $event->reply;
        $replier = $event->replier;
        $topic_creator = User::query()->find($reply->topic->creator_id);

        if ($replier->ID == $topic_creator->ID) {
            self::notifyMembers($reply, $replier);
        } else {
            self::notifyTopicCreator($reply);
        }
    }

    public static function notifyMembers(Reply $reply, User $replier)
    {
        $topic = $reply->topic;

        # find 7Learn members to notify
        $members = [User::query()->find($topic->product->teacher_id)];
        foreach ($topic->replies as $r) {
            $r_user = User::query()->find($r->ID);
            if ($r_user->hasRole('mentor')) {
                $members[] = $r;
            }
        }

        $delay_mins = 0;
        foreach ($members as $member) {
            // TODO: Send SMS
            /*if (Validation::is_valid_mobile($member->mobile)) {
                SmsService::queueInstantly($member->mobile, 'new-reply-owner', [
                    $member->firstname,
                    $replier->display_name,
                    subWords($reply->topic->title, 30).PHP_EOL."7Learn.com/r/$reply->id",
                ])->delay(Carbon::now()->addMinute($delay_mins));
            }*/
            $delay_mins += self::DELAY_MINS;
        }
    }

    public static function notifyTopicCreator(Reply $reply, User $replier)
    {
        $topic = $reply->topic;
        $topic_creator = User::query()->find($topic->creator_id);

        // TODO: Send SMS
        /*if (Validation::is_valid_mobile($topic_creator->mobile)) {
            SmsService::queueInstantly($topic_creator->mobile, 'new-reply-others', [
                $replier->display_name,
                subWords($topic->title, 30).PHP_EOL."7Learn.com/r/$reply->id",
            ]);
        }*/
    }
}
