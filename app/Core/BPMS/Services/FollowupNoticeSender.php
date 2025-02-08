<?php

namespace App\Core\BPMS\Services;

use App\Core\BPMS\Entities\Followup;
use App\Core\BPMS\Entities\Task;
use App\Core\Notify\DTOs\NotificationData;
use App\Core\Notify\DTOs\NotificationRecipientDto;
use App\Core\Notify\DTOs\NotifyContent;
use App\Core\Notify\Entities\Notification;
use App\Core\Notify\Enums\EmailTheme;
use App\Core\Notify\Enums\NotificationType;
use App\Core\Notify\Services\Notification\NotificationCreator;
use App\Core\Notify\Utilities\Recipient;

class FollowupNoticeSender
{
    public const FOLLOWUP_NOTIFICATION_TITLE = 'Followup notice';

    public function send(Followup $notice): Notification
    {
        if (! $notice->type->isNotice()) {
            throw new \InvalidArgumentException(
                'Followup type is not notice'
            );
        }
        $notifyContent = $this->getNotifyContent($notice);
        $recipient = new NotificationRecipientDto(
            $notifyContent,
            $this->getRecipientDataFromTask($notice->task),
        );

        return resolve(NotificationCreator::class)
            ->handle(
                new NotificationData(
                    $notifyContent,
                    [$recipient],
                    NotificationType::Followup
                )
            );
    }

    private function getRecipientDataFromTask(Task $task): array
    {
        return array_merge(
            ['mobile' => $task->mobile, 'email' => $task->email],
            null !== $task->user ? Recipient::getRecipientDataFromUser($task->user) : [],
        );
    }

    private function getNotifyContent(Followup $notice): NotifyContent
    {
        $content = $notice->payload->get('content');
        $notifyContent = new NotifyContent(
            [$notice->channel->value],
            self::FOLLOWUP_NOTIFICATION_TITLE,
        );
        $notifyContent
            ->setMailContent($content)
            ->setTelegramContent($content)
            ->setSmsContent($content)
            ->setAppContent($content)
            ->setSubject($notice->payload->get('email_title'))
            ->setMailTheme(EmailTheme::Default);

        return $notifyContent;
    }
}
