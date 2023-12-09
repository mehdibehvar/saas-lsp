<?php

namespace App\Modules\Support\Listeners;


use App\Modules\Support\Entities\Topic;
use App\Modules\Support\Contracts\SupportNotificationHandler;
use App\Modules\Support\Notifications\SupportNotification;
use Illuminate\Support\Facades\Notification;

class SendReplyCreationNotifications extends SupportNotificationHandler
{
    public function handle($event): void
    {
        if (!$this->existsOwnerReplyOptions() && !$this->existsOtherReplyOptions()) {
            return;
        }

        /* @var Topic $topic */
        $topic = $event->topic;

        if ($this->existsOwnerReplyOptions() && $topic->status->isOwnerReplied()) {
            $ownerReplyOptions = $this->getOwnerReplyOptions();
            $teacher = $this->getMainTeacher($topic, !empty($ownerReplyOptions['send_to_teachers']));
            if (!is_null($teacher)) {
                Notification::send($teacher, new SupportNotification($event, $ownerReplyOptions));
            }

            $mentors = $this->getMentors(
                $topic,
                $ownerReplyOptions['mentor_count'] ?? 1,
                empty($ownerReplyOptions['send_to_mentors'])
            );

            $i = 1;
            foreach ($mentors as $mentor) {
                dispatch(function () use ($event, $mentor, $ownerReplyOptions) {
                    /* @var Topic $topic */
                    $topic = $event->topic;
                    $topic->fresh();
                    // Only if topic has not received a reply before.
                    if ($topic->status->isOwnerReplied()) {
                        Notification::sendNow($mentor, new SupportNotification($event, $ownerReplyOptions));
                    }
                })->delay(now()->addMinutes($i * config('support.notification_delay', 3)));
                $i++;
            }
        }

        if ($this->existsOtherReplyOptions() && $topic->status->isOtherReplied()) {
            $otherReplyOptions = $this->getOtherReplyOptions();
            if (!empty($otherReplyOptions['send_to_owner'])) {
                Notification::send($topic->creator, new SupportNotification($event, $otherReplyOptions));
            }
        }
    }
}
