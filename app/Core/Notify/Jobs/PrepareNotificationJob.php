<?php

declare(strict_types=1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Core\Notify\Jobs;

use App\Core\Notify\DTOs\NotificationData;
use App\Core\Notify\DTOs\NotificationRecipientDto;
use App\Core\Notify\DTOs\NotificationTiming;
use App\Core\Notify\Entities\Notification;
use App\Core\Notify\Entities\NotificationItem;
use App\Core\Notify\Entities\NotificationRecipient;
use App\Core\Notify\Enums\NotificationRecipientStatus;
use App\Core\Notify\Services\Notification\StatusUpdater;
use App\Core\Notify\Utilities\QueueNotification;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection as BaseCollection;

class PrepareNotificationJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public function __construct(
        private readonly Notification $notification,
        private readonly NotificationItem $notificationItem,
        private readonly NotificationData $notificationData,
    ) {
        $this->onQueue('prepare-notification');
    }

    public function handle(): void
    {
        $recipients = $this->getRecipients();
        if ($recipients->isEmpty()) {
            return;
        }
        $this->notificationItem->recipients()->createMany($recipients);
        $this->createQueueForRecipients($this->notificationItem->recipients);
    }

    public function addRecipient(
        BaseCollection           $recipients,
        NotificationRecipientDto $recipient,
        ?Carbon                  $sendAt = null
    ): void {
        if ($this->existsRecipient($recipient)) {
            return;
        }
        $recipients->add([
            'notification_id' => $this->notification->id,
            'user_id' => $recipient->getUserId(),
            'email' => $recipient->getEmail(),
            'mobile' => $recipient->getMobile(),
            'telegram_chat_id' => $recipient->getTelegramChatId(),
            'recipient_data' => $recipient->getRecipientData(),
            'status' => NotificationRecipientStatus::INIT,
            'template' => $this->notificationData->getChannelTemplate($this->notificationItem->channel),
            'send_at' => $sendAt,
        ]);
    }

    public function existsRecipient(NotificationRecipientDto $recipient): bool
    {
        return NotificationRecipient::query()
            ->where('notification_id', '=', $this->notification->id)
            ->where('notification_item_id', '=', $this->notificationItem->id)
            ->where('user_id', '=', $recipient->getUserId())
            ->where('email', '=', $recipient->getEmail())
            ->where('mobile', '=', $recipient->getMobile())
            ->exists();
    }

    private function createQueueForRecipients(Collection $recipients): void
    {
        $statusUpdater = app(StatusUpdater::class);

        $recipients
            ->each(static function (NotificationRecipient $notificationUser) use ($statusUpdater): void {
                if ($notificationUser->send_at !== null && $notificationUser->send_at > now()) {
                    return;
                }
                QueueNotification::createAQueue($statusUpdater, $notificationUser);
            });
    }

    private function getRecipients(): BaseCollection
    {
        $recipientsData = $this->notificationData->getRecipients();
        $recipients = collect();
        if (empty($recipientsData)) {
            return $recipients;
        }

        $timing = $this->notificationData->getTiming();

        if ($timing === null) {
            foreach ($recipientsData as $recipient) {
                $this->addRecipient($recipients, $recipient);
            }

            return $recipients;
        }
        $this->schedule($recipients, $timing, $recipientsData);

        return $recipients;
    }

    private function schedule(BaseCollection $recipients, NotificationTiming $timing, array $recipientsData): void
    {
        // 18 - 3637
        $bundle = $timing->getBundle();
        $sendAt = $timing->getSendAt();
        $bundleRecipientsData = array_chunk($recipientsData, $bundle->getSize());

        foreach ($bundleRecipientsData as $chunkRecipientsData) {
            foreach ($chunkRecipientsData as $recipientData) {
                $this->addRecipient($recipients, $recipientData, $sendAt);
            }
            $sendAt = clone $sendAt;
            $sendAt->addSeconds($bundle->getDelay());
        }
    }
}
