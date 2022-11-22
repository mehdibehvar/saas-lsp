<?php

namespace Modules\Support\Listeners;

use Modules\Core\Entities\Mentor;
use Modules\Support\Entities\Topic;
use Modules\Support\Enums\Subject;
use Modules\Support\Events\TopicOpened;
use Modules\User\Entities\User;

// TODO: Find App\Core\Notification\Sms\SmsService class.
// TODO: Find App\Core\Notification\Email\MailService class.
// TODO: Find App\Utilities\Validation class.

final class SendTopicNotifications
{
    const DELAY_MINS = 5;

    public static function handle(TopicOpened $event)
    {
        $topic = $event->topic;
        $creator = $event->user;

        if ($creator->hasRole('teacher') || $creator->hasRole('mentor') || $topic->subject != Subject::QUESTION) {
            return;
        }

        self::notifyTeacher($topic);
        self::notifyMentors($topic);
    }

    public static function notifyTeacher(Topic $topic)
    {
        $teacher = User::query()->find($topic->product->teacher_id);
        // TODO: Send SMS
        /*if (Validation::is_valid_mobile($teacher->mobile)) {
            SmsService::queueInstantly($teacher->mobile, 'new-topic', [
                $topic->product->title,
                subWords($topic->title, 30),
                "7Learn.com/t/$topic->id",
            ]);
        }*/

        // TODO: Send Email
        /*MailService::queue($teacher->user_email, "سوال جدید برای دوره {$topic->product->title}", 'support.new-topic',
                           [
                               'member_name' => $teacher->firstname,
                               'creator_name' => $topic->creator->display_name,
                               'product_title' => $topic->product->title,
                               'topic_title' => $topic->title,
                               'topic_url' => $topic->short_url,
                           ]
        );*/
    }

    public static function notifyMentors(Topic $topic)
    {
        $mentors = Mentor::productMentors($topic->product->id, true);
        $delay_mins = 0;
        foreach ($mentors as $mentor) {
            // TODO: Send SMS
            /*if (Validation::is_valid_mobile($mentor->mobile)) {
                SmsService::queueInstantly($mentor->mobile, 'new-topic', [
                    $topic->product->title,
                    subWords($topic->title, 30),
                    "7Learn.com/t/$topic->id",
                ])->delay(Carbon::now()->addMinute($delay_mins));
            }*/

            // TODO: Send Email
            /*MailService::queue($mentor->user_email, "سوال جدید برای دوره {$topic->product->title}", 'support.new-topic',
                               [
                                   'member_name' => $mentor->firstname,
                                   'creator_name' => $topic->creator->display_name,
                                   'product_title' => $topic->product->title,
                                   'topic_title' => $topic->title,
                                   'topic_url' => $topic->short_url,
                               ]
            )->delay(Carbon::now()->addMinute($delay_mins));*/

            $delay_mins += self::DELAY_MINS;
        }
    }
}
