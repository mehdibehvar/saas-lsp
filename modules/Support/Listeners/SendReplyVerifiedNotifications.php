<?php

namespace Modules\Support\Listeners;

use App\Core\Notification\Email\MailService;
use App\Core\Notification\Sms\SmsService;
use App\Modules\Support\Models\Reply\Reply;
use App\Services\User\AuthService;
use App\Utilities\Validation;
use Modules\Support\Events\TopicVerified;
use Modules\User\Entities\User;

final class SendReplyVerifiedNotifications
{
    public static function execute(TopicVerified $event)
    {
        $reply = $event->reply;
        $replier = $event->replier;
        $topic_creator = User::query()->find($reply->topic->creator_id);

        // TODO: Send SMS
        /*if (Validation::is_valid_mobile($replier->mobile)) {
            SmsService::queueInstantly($replier->mobile, 'mark-as-best-reply', [
                $replier->firstname,
                $topic_creator->firstname,
                subWords($reply->topic->title, 30).PHP_EOL."7Learn.com/r/$reply->id",
            ]);
        }*/

        // TODO: Send Email
        /*MailService::queue($replier->user_email, "پاسخ شما بهترین پاسخ شد", 'support.topic-resolved',
                           [
                               'replier_name' => $replier->firstname,
                               'creator_name' => $topic_creator->display_name,
                               'topic_title' => $reply->topic->title,
                               'topic_url' => $reply->short_url,
                           ]
        );*/
    }
}
