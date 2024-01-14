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

namespace App\Core\Notify\Services\NotificationsUserService;

use App\Core\Notify\Contracts\BaseNotificationTemplate;
use App\Core\Notify\Entities\Notification;
use App\Core\Notify\Entities\NotificationUser;
use App\Core\Notify\Enums\NotificationStatus;
use App\Core\Notify\Enums\NotificationVisibility;
use App\Core\Notify\Http\Resources\API\V1\NotificationUserResource;
use App\Core\Notify\Jobs\SendNotificationJob;
use App\Core\Notify\Repositories\NotificationRepository;
use App\Core\Notify\Repositories\NotificationUserRepository;
use App\Core\Notify\Services\NotificationService\NotificationService;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class NotificationUserService
{
    public function __construct(
        private readonly NotificationUserRepository $notifUserRepository,
        private readonly NotificationRepository $notifRepository
    ) {
    }

    public function setQueuedStatus(int $notificationUserId): NotificationUser
    {
        return DB::transaction(function () use ($notificationUserId) {
            /** @var NotificationService $notificationService */
            $notificationService = app(NotificationService::class);

            /** @var NotificationUser $notificationUser */
            $notificationUser = $this->notifUserRepository->update([
                'status' => NotificationStatus::QUEUED,
                'error'  => null,
            ], $notificationUserId);

            $notification = $notificationUser->notification;
            match ($notification->visibility) {
                NotificationVisibility::PRIVATE => $this->setPrivateNotificationInQueuedStatus($notification),
                NotificationVisibility::PUBLIC  => $this->setPublicNotificationStatus(
                    $notification->id,
                    NotificationStatus::QUEUED
                )
            };

            return $notificationUser;
        });
    }

    public function setSendStatus(int $notificationUserId): NotificationUser
    {
        return DB::transaction(function () use ($notificationUserId) {
            /** @var NotificationService $notificationService */
            $notificationService = app(NotificationService::class);

            /** @var NotificationUser $notificationUser */
            $notificationUser = $this->notifUserRepository->update([
                'status'  => NotificationStatus::SENT,
                'error'   => null,
                'send_at' => Carbon::now(),
            ], $notificationUserId);

            $notification = $notificationUser->notification;
            match ($notification->visibility) {
                NotificationVisibility::PRIVATE => $this->setPrivateNotificationInSentStatus($notification),
                NotificationVisibility::PUBLIC  => $this->setPublicNotificationStatus(
                    $notification->id,
                    NotificationStatus::SENT
                )
            };

            return $notificationUser;
        });
    }

    public function setReadStatus(int $notificationUserId): ?NotificationUser
    {
        return DB::transaction(function () use ($notificationUserId) {
            /** @var NotificationService $notificationService */
            $notificationService = app(NotificationService::class);

            /** @var NotificationUser $notificationUser */
            $notificationUser = $this->notifUserRepository->update([
                'read_at' => Carbon::now(),
                'status'  => NotificationStatus::READ,
            ], $notificationUserId);

            $notification = $notificationUser->notification;
            match ($notification->visibility) {
                NotificationVisibility::PRIVATE => $this->setPrivateNotificationInReadStatus($notification),
                NotificationVisibility::PUBLIC  => $this->setPublicNotificationStatus(
                    $notification->id,
                    NotificationStatus::READ
                )
            };

            return $notificationUser->fresh();
        });
    }

    public function setFailedStatus(int $notificationUserId, string $error): NotificationUser
    {
        return DB::transaction(function () use ($notificationUserId, $error) {
            /** @var NotificationUser $notificationUser */
            $notificationUser = $this->notifUserRepository->update([
                'status'  => NotificationStatus::FAILED,
                'error'   => $error,
                'send_at' => null,
                'read_at' => null,
            ], $notificationUserId);

            /** @var NotificationService $notificationService */
            $notificationService = app(NotificationService::class);

            $notification = $notificationUser->notification;
            match ($notification->visibility) {
                NotificationVisibility::PRIVATE => $this->setPrivateNotificationInFailedStatus(
                    $notification,
                    $error
                ),
                NotificationVisibility::PUBLIC => $this->setPublicNotificationStatus(
                    $notification->id,
                    NotificationStatus::FAILED
                )
            };

            return $notificationUser;
        });
    }

    public function setRetryToSendStatus(int $notificationUserId): NotificationUser
    {
        return DB::transaction(function () use ($notificationUserId) {
            /** @var NotificationService $notificationService */
            $notificationService = app(NotificationService::class);

            /** @var NotificationUser $notificationUser */
            $notificationUser = $this->notifUserRepository->update([
                'status' => NotificationStatus::TRYING_TO_SEND,
            ], $notificationUserId);

            $notificationUser->increment('try_count');

            $notification = $notificationUser->notification;
            match ($notification->visibility) {
                NotificationVisibility::PRIVATE => $this->setPrivateNotificationInTryingToSendStatus(
                    $notification
                ),
                NotificationVisibility::PUBLIC => $this->setPublicNotificationStatus(
                    $notification->id,
                    NotificationStatus::TRYING_TO_SEND
                )
            };

            return $notificationUser->fresh();
        });
    }

    public function setTemplate(int $notificationUserId, BaseNotificationTemplate $template): NotificationUser
    {
        return $this->notifUserRepository->update([
            'template' => $template,
        ], $notificationUserId);
    }

    public function getStatusesOfPublicNotification(int $notificationUserId): array|Collection
    {
        return $this->notifUserRepository->getStatusesOfPublicNotification($notificationUserId);
    }

    public function retrySendNotification(NotificationUser $notificationUser)
    {
        if ($notificationUser->isLastTryTimePast() || $notificationUser->isReachToMaxTryCount()) {
            return NotificationUserResource::make($notificationUser);
        }

        $this->setRetryToSendStatus($notificationUser->id);
        SendNotificationJob::dispatch($notificationUser, $notificationUser->template);
        $notificationUser->fresh(['notification']);

        return NotificationUserResource::make($notificationUser);
    }

    public function setPublicNotificationStatus(int $notificationId, NotificationStatus $status): Notification
    {
        $notificationStatuses = $this->getStatusesOfPublicNotification($notificationId);
        $lowestNotifStatus    = $notificationStatuses->first();

        $update = [
            'status' => $lowestNotifStatus->status,
        ];

        if (NotificationStatus::SENT === $status) {
            $update['success_count'] = $this->getSentCountInPublicNotification($notificationStatuses);
        }

        if (NotificationStatus::FAILED === $status) {
            $update['failed_count'] = $this->getFailedCountInPublicNotification($notificationStatuses);
        }

        return $this->notifRepository->update($update, $notificationId);
    }

    private function setPrivateNotificationInQueuedStatus(Notification $notification): Notification
    {
        return $this->notifRepository->update([
            'status' => NotificationStatus::QUEUED,
        ], $notification->id);
    }

    private function setPrivateNotificationInSentStatus(Notification $notification): Notification
    {
        if ($notification->failed_count > 0) {
            $notification->decrement('failed_count');
        }

        $successCount = $notification->increment('success_count');

        return $this->notifRepository->update([
            'status' => NotificationStatus::SENT,
        ], $notification->id);
    }

    private function setPrivateNotificationInReadStatus(Notification $notification): Notification
    {
        return $this->notifRepository->update([
            'status' => NotificationStatus::READ,
        ], $notification->id);
    }

    private function setPrivateNotificationInFailedStatus(Notification $notification, string $error): Notification
    {
        if ($notification->success_count > 0) {
            $notification->decrement('success_count');
        }

        $notification->increment('failed_count');

        return $this->notifRepository->update([
            'status' => NotificationStatus::FAILED,
        ], $notification->id);
    }

    private function setPrivateNotificationInTryingToSendStatus(Notification $notification): Notification
    {
        return $this->notifRepository->update([
            'status' => NotificationStatus::TRYING_TO_SEND,
        ], $notification->id);
    }

    private function getFailedCountInPublicNotification(Collection $notificationStatuses): int
    {
        $firstFailedNotif = $notificationStatuses
            ->where('status', '=', NotificationStatus::FAILED)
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
            ->where('status', '=', NotificationStatus::SENT)
            ->first()
        ;

        $successCount = 0;

        if ($firstSentNotif) {
            $successCount = $firstSentNotif->totalInThisStatus;
        }

        return $successCount;
    }
}
