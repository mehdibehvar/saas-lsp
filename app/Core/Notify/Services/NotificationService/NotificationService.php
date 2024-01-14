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

namespace App\Core\Notify\Services\NotificationService;

use App\Core\Notify\DTOs\NotificationDto;
use App\Core\Notify\Entities\Notification;
use App\Core\Notify\Enums\NotificationStatus;
use App\Core\Notify\Jobs\PrepareNotificationJob;
use App\Core\Notify\Repositories\NotificationRepository;
use App\Core\Notify\Services\NotificationTemplateService\NotificationTemplateService;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class NotificationService
{
    public function __construct(
        private readonly NotificationRepository $notifRepository,
        private readonly NotificationTemplateService $notifTemplateService
    ) {
    }

    public function createNotification(NotificationDto $notificationDto): Notification
    {
        return DB::transaction(function () use ($notificationDto) {
            $notificationTemplate = $this->notifTemplateService->createTemplate($notificationDto->getTemplate());

            /** @var Notification $notification */
            $notification = $this->notifRepository->create([
                'notification_template_id' => $notificationTemplate->id,
                'title'                    => $notificationDto->getTitle(),
                'subject'                  => $notificationDto->getSubject(),
                'message'                  => $notificationDto->getTemplate()->protectedParse(),
                'visibility'               => $notificationDto->getVisibility(),
                'status'                   => NotificationStatus::INIT,
                'success_count'            => 0,
                'failed_count'             => 0,
                'last_try_time'            => Carbon::now()
                    ->addHours($notificationDto->getTemplate()->getLastTryTimeInHour()),

                'max_try_count' => $notificationDto->getTemplate()->getMaxTryCount(),
                'type'          => $notificationDto->getType(),
            ]);

            PrepareNotificationJob::dispatch($notification, $notificationDto);

            return $notification->fresh();
        });
    }
}
