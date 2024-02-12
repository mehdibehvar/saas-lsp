<?php

namespace App\Core\Notify\Services\Notification;

use App\Core\Notify\Entities\NotificationUser;
use App\Core\Notify\Enums\NotificationStatus;
use App\Core\Notify\Enums\NotificationUserStatus;
use App\Core\Notify\Repositories\NotificationItemRepository;
use App\Core\Notify\Repositories\NotificationRepository;
use App\Core\Notify\Repositories\NotificationUserRepository;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class StatusUpdater
{
    public function __construct(
        private readonly NotificationRepository $notifyRepository,
        private readonly NotificationUserRepository $notifyUserRepository,
        private readonly NotificationItemRepository $notifyItemRepository,
    ) {
    }

    public function toQueued(int $notificationUserId): bool
    {
        /** @var NotificationUser $notificationUser */
        $notificationUser = $this->notifyUserRepository->update([
            'status' => NotificationUserStatus::QUEUED,
            'error'  => null,
        ], $notificationUserId);

        $this->notifyItemRepository->update([
            'status' => NotificationStatus::Sending
        ], $notificationUser->notification_item_id);
        $this->notifyRepository->update([
            'status' => NotificationStatus::Sending
        ], $notificationUser->notification_id);

        return true;
    }

    public function toSent(int $notificationUserId): bool
    {
        /** @var NotificationUser $notificationUser */
        $notificationUser = $this->notifyUserRepository->update([
            'status' => NotificationUserStatus::SENT,
            'error'  => null,
            'sent_at' => Carbon::now(),
        ], $notificationUserId);
        $notificationUser->increment('try_count');

        $notificationItem = $notificationUser->item;
        $notificationItem->increment('success_count');

        if ($this->notifyUserRepository
                ->allBeenSent('notification_item_id', $notificationUser->notification_item_id)) {
            $this->notifyItemRepository->update([
                'status' => NotificationStatus::Sent
            ], $notificationUser->notification_item_id);
        }

        if ($this->notifyUserRepository
            ->allBeenSent('notification_id', $notificationUser->notification_id)) {
            $this->notifyRepository->update([
                'status' => NotificationStatus::Sent
            ], $notificationItem->notification_id);
        }

        return true;
    }

    public function toFailed(int $notificationUserId, string $error): bool
    {
        /** @var NotificationUser $notificationUser */
        $notificationUser = $this->notifyUserRepository->update([
            'status'  => NotificationUserStatus::FAILED,
            'error'   => $error,
            'sent_at' => null,
            'read_at' => null,
        ], $notificationUserId);
        $notificationUser->increment('try_count');

        $notificationItem = $notificationUser->item;
        $notificationItem->increment('failed_count');

        $this->notifyItemRepository->update([
            'status' => NotificationStatus::Failed
        ], $notificationUser->notification_item_id);
        $this->notifyRepository->update([
            'status' => NotificationStatus::Failed
        ], $notificationItem->notification_id);

        return true;
    }

    public function toTryingToSend(int $notificationUserId): bool
    {
        $this->notifyUserRepository->update([
            'status' => NotificationUserStatus::TRYING_TO_SEND,
        ], $notificationUserId);

        return true;
    }
}
