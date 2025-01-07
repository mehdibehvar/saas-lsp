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

    public function send(Followup $followup): Notification
    {
        if (! $followup->type->isNotice()) {
            throw new \InvalidArgumentException(
                'Followup type is not notice'
            );
        }
        $notifyContent = $this->getNotifyContent($followup);
        $recipient = new NotificationRecipientDto(
            $notifyContent,
            $this->getRecipientDataFromTask($followup->task),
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

    private function getNotifyContent(Followup $followup): NotifyContent
    {
        $content = $followup->payload->get('content');
        $notifyContent = new NotifyContent(
            [$followup->channel->value],
            self::FOLLOWUP_NOTIFICATION_TITLE,
        );
        $notifyContent
            ->setMailContent($content)
            ->setTelegramContent($content)
            ->setSmsContent($content)
            ->setAppContent($content)
            ->setSubject($followup->payload->get('email_title'))
            ->setMailTheme(EmailTheme::Default);

        return $notifyContent;
    }
}
