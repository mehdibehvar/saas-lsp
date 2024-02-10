<?php

declare(strict_types = 1);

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

namespace App\Core\Notify\Services\Notification;

use App\Core\Notify\Entities\Notification;
use App\Core\Notify\Entities\NotificationUser;
use App\Core\Notify\Enums\NotificationUserStatus;
use App\Core\Notify\Enums\NotificationVisibility;
use App\Core\Notify\Repositories\NotificationRepository;
use App\Core\Notify\Repositories\NotificationUserRepository;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class StatusManager
{
    public function __construct(
        private readonly NotificationUserRepository $notifyUserRepository,
        private readonly NotificationRepository $notifyRepository
    ) {
    }

    public function setQueuedStatus(int $notificationUserId): NotificationUser
    {
        return DB::transaction(function () use ($notificationUserId) {
            /** @var NotificationUser $notificationUser */
            $notificationUser = $this->notifyUserRepository->update([
                'status' => NotificationUserStatus::QUEUED,
                'error'  => null,
            ], $notificationUserId);

            $notification = $notificationUser->notification;
            match ($notification->visibility) {
                NotificationVisibility::PRIVATE => $this->setPrivateNotificationInQueuedStatus($notification),
                NotificationVisibility::PUBLIC  => $this->setPublicNotificationStatus(
                    $notification->id,
                    NotificationUserStatus::QUEUED
                )
            };

            return $notificationUser;
        });
    }

    public function setSendStatus(int $notificationUserId): NotificationUser
    {
        return DB::transaction(function () use ($notificationUserId) {
            /** @var NotificationUser $notificationUser */
            $notificationUser = $this->notifyUserRepository->update([
                'status'  => NotificationUserStatus::SENT,
                'error'   => null,
                'send_at' => Carbon::now(),
            ], $notificationUserId);
            $notificationUser->increment('try_count');

            $notification = $notificationUser->notification;
            match ($notification->visibility) {
                NotificationVisibility::PRIVATE => $this->setPrivateNotificationInSentStatus($notification),
                NotificationVisibility::PUBLIC  => $this->setPublicNotificationStatus(
                    $notification->id,
                    NotificationUserStatus::SENT
                )
            };

            return $notificationUser;
        });
    }

    public function setReadStatus(int $notificationUserId): ?NotificationUser
    {
        return DB::transaction(function () use ($notificationUserId) {
            /** @var NotificationUser $notificationUser */
            $notificationUser = $this->notifyUserRepository->update([
                'read_at' => Carbon::now(),
                'status'  => NotificationUserStatus::READ,
            ], $notificationUserId);

            $notification = $notificationUser->notification;
            match ($notification->visibility) {
                NotificationVisibility::PRIVATE => $this->setPrivateNotificationInReadStatus($notification),
                NotificationVisibility::PUBLIC  => $this->setPublicNotificationStatus(
                    $notification->id,
                    NotificationUserStatus::READ
                )
            };

            return $notificationUser->fresh();
        });
    }

    public function setFailedStatus(int $notificationUserId, string $error): NotificationUser
    {
        return DB::transaction(function () use ($notificationUserId, $error) {
            /** @var NotificationUser $notificationUser */
            $notificationUser = $this->notifyUserRepository->update([
                'status'  => NotificationUserStatus::FAILED,
                'error'   => $error,
                'send_at' => null,
                'read_at' => null,
            ], $notificationUserId);
            $notificationUser->increment('try_count');

            $notification = $notificationUser->notification;
            match ($notification->visibility) {
                NotificationVisibility::PRIVATE => $this->setPrivateNotificationInFailedStatus(
                    $notification,
                    $notificationUserId,
                    $error
                ),
                NotificationVisibility::PUBLIC => $this->setPublicNotificationStatus(
                    $notification->id,
                    NotificationUserStatus::FAILED
                )
            };

            return $notificationUser;
        });
    }

    public function setRetryToSendStatus(int $notificationUserId): NotificationUser
    {
        return DB::transaction(function () use ($notificationUserId) {
            /** @var NotificationUser $notificationUser */
            $notificationUser = $this->notifyUserRepository->update([
                'status' => NotificationUserStatus::TRYING_TO_SEND,
            ], $notificationUserId);

            $notificationUser->increment('try_count');

            $notification = $notificationUser->notification;
            match ($notification->visibility) {
                NotificationVisibility::PRIVATE => $this->setPrivateNotificationInTryingToSendStatus(
                    $notification
                ),
                NotificationVisibility::PUBLIC => $this->setPublicNotificationStatus(
                    $notification->id,
                    NotificationUserStatus::TRYING_TO_SEND
                )
            };

            return $notificationUser->fresh();
        });
    }

    public function getStatusesOfPublicNotification(int $notificationUserId): array|Collection
    {
        return $this->notifyUserRepository->getStatusesOfPublicNotification($notificationUserId);
    }

    public function setPublicNotificationStatus(int $notificationId, NotificationUserStatus $status): Notification
    {
        $notificationStatuses = $this->getStatusesOfPublicNotification($notificationId);
        $lowestNotifStatus    = $notificationStatuses->first();

        $update = [
            'status' => $lowestNotifStatus->status,
        ];

        if (NotificationUserStatus::SENT === $status) {
            $update['success_count'] = $this->getSentCountInPublicNotification($notificationStatuses);
        }

        if (NotificationUserStatus::FAILED === $status) {
            $update['failed_count'] = $this->getFailedCountInPublicNotification($notificationStatuses);
        }

        return $this->notifyRepository->update($update, $notificationId);
    }

    private function setPrivateNotificationInQueuedStatus(Notification $notification): Notification
    {
        return $this->notifyRepository->update([
            'status' => NotificationUserStatus::QUEUED,
        ], $notification->id);
    }

    private function setPrivateNotificationInSentStatus(Notification $notification): Notification
    {
        if ($notification->failed_count > 0) {
            $notification->decrement('failed_count');
        }

        $successCount = $notification->increment('success_count');

        return $this->notifyRepository->update([
            'status' => NotificationUserStatus::SENT,
        ], $notification->id);
    }

    private function setPrivateNotificationInReadStatus(Notification $notification): Notification
    {
        return $this->notifyRepository->update([
            'status' => NotificationUserStatus::READ,
        ], $notification->id);
    }

    private function setPrivateNotificationInFailedStatus(
        Notification $notification,
        int          $notificationUserId,
        string       $error
    ): Notification {
        $this->notifyUserRepository->update([
            'status'  => NotificationUserStatus::FAILED,
            'error'   => $error,
            'send_at' => null,
            'read_at' => null,
        ], $notificationUserId);

        if ($notification->success_count > 0) {
            $notification->decrement('success_count');
        }

        $notification->increment('failed_count');

        return $this->notifyRepository->update([
            'status' => NotificationUserStatus::FAILED,
        ], $notification->id);
    }

    private function setPrivateNotificationInTryingToSendStatus(Notification $notification): Notification
    {
        return $this->notifyRepository->update([
            'status' => NotificationUserStatus::TRYING_TO_SEND,
        ], $notification->id);
    }

    private function getFailedCountInPublicNotification(Collection $notificationStatuses): int
    {
        $firstFailedNotif = $notificationStatuses
            ->where('status', '=', NotificationUserStatus::FAILED)
            ->first()
        ;

        $failedCount = 0;

        if ($firstFailedNotif) {
            $failedCount = $firstFailedNotif->totalInThisStatus;
        }

        return $failedCount;
    }

    private function getSentCountInPublicNotification(Collection $notificationStatuses): int
    {
        $firstSentNotif = $notificationStatuses
            ->where('status', '=', NotificationUserStatus::SENT)
            ->first()
        ;

        $successCount = 0;

        if ($firstSentNotif) {
            $successCount = $firstSentNotif->totalInThisStatus;
        }

        return $successCount;
    }
}
