<?php

namespace App\Core\Notify\Services\Notification;

use App\Core\Notify\Entities\NotificationRecipient;
use App\Core\Notify\Enums\NotificationStatus;
use App\Core\Notify\Enums\NotificationRecipientStatus;
use App\Core\Notify\Repositories\NotificationItemRepository;
use App\Core\Notify\Repositories\NotificationRepository;
use App\Core\Notify\Repositories\NotificationRecipientRepository;
use Carbon\Carbon;

class StatusUpdater
{
    public function __construct(
        private readonly NotificationRepository          $notifyRepository,
        private readonly NotificationRecipientRepository $recipientRepository,
        private readonly NotificationItemRepository      $notifyItemRepository,
    ) {
    }

    public function toQueued(int $notificationUserId): bool
    {
        /** @var NotificationRecipient $notificationUser */
        $notificationUser = $this->recipientRepository->update(
            [
                'status' => NotificationRecipientStatus::QUEUED,
                'error'  => null,
            ],
            $notificationUserId
        );

        $this->notifyItemRepository->update(
            ['status' => NotificationStatus::Sending],
            $notificationUser->notification_item_id
        );
        $this->notifyRepository->update(
            ['status' => NotificationStatus::Sending],
            $notificationUser->notification_id
        );

        return true;
    }

    public function toSent(int $notificationRecipientId): bool
    {
        /** @var NotificationRecipient $notificationRecipient */
        $notificationRecipient = $this->recipientRepository->update(
            [
                'status' => NotificationRecipientStatus::SENT,
                'error'  => null,
                'sent_at' => Carbon::now(),
            ],
            $notificationRecipientId
        );
        $notificationRecipient->increment('try_count');

        $notificationItem = $notificationRecipient->item;
        $notificationItem->increment('success_count');

        if ($this->recipientRepository
                ->allBeenSent('notification_item_id', $notificationRecipient->notification_item_id)) {
            $this->notifyItemRepository->update(
                ['status' => NotificationStatus::Sent],
                $notificationRecipient->notification_item_id
            );
        }

        if ($this->recipientRepository
            ->allBeenSent('notification_id', $notificationRecipient->notification_id)) {
            $this->notifyRepository->update(
                ['status' => NotificationStatus::Sent],
                $notificationItem->notification_id
            );
        }

        return true;
    }

    public function toFailed(int $notificationUserId, string $error): bool
    {
        /** @var NotificationRecipient $notificationUser */
        $notificationUser = $this->recipientRepository->update([
            'status'  => NotificationRecipientStatus::FAILED,
            'error'   => $error,
            'sent_at' => null,
            'read_at' => null,
        ], $notificationUserId);
        $notificationUser->increment('try_count');

        $notificationItem = $notificationUser->item;
        $notificationItem->increment('failed_count');

        $this->notifyItemRepository->update(
            ['status' => NotificationStatus::Failed],
            $notificationUser->notification_item_id
        );
        $this->notifyRepository->update(
            ['status' => NotificationStatus::Failed],
            $notificationItem->notification_id
        );

        return true;
    }

    public function toTryingToSend(int $notificationUserId): bool
    {
        $this->recipientRepository->update(
            ['status' => NotificationRecipientStatus::TRYING_TO_SEND],
            $notificationUserId
        );

        return true;
    }
}
