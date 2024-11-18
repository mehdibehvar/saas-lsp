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

use App\Core\Notify\DTOs\NotificationData;
use App\Core\Notify\Entities\Notification;
use App\Core\Notify\Entities\NotificationItem;
use App\Core\Notify\Enums\NotificationChannel;
use App\Core\Notify\Enums\NotificationStatus;
use App\Core\Notify\Jobs\PrepareNotificationJob;
use App\Core\Notify\Repositories\NotificationItemRepository;
use App\Core\Notify\Repositories\NotificationRepository;
use App\Core\Notify\Repositories\NotificationTemplateRepository;
use Illuminate\Support\Facades\DB;

class NotificationCreator
{
    public function __construct(
        private readonly NotificationRepository $notifyRepo,
        private readonly NotificationItemRepository $itemRepo,
        private readonly NotificationTemplateRepository $notifyTemplateRepo
    ) {
    }

    public function handle(NotificationData $notificationData): Notification
    {
        return DB::transaction(function () use ($notificationData) {
            $content      = $notificationData->getContent();
            $notification = $this->notificationStore($notificationData);
            $this->cleanUpNotificationItems($notification, $content->getChannels());
            foreach ($content->getChannels() as $channel) {
                $channel       = NotificationChannel::from($channel);
                $template      = $notificationData->getChannelTemplate($channel);
                $templateModel = $this->notifyTemplateRepo
                    ->newQuery()
                    ->createTemplate($template)
                ;
                $payload = [];
                if ($channel->isEmail()) {
                    $payload = [
                        'mail_theme' => $content->getMailTheme(),
                        'mail_title' => $content->getSubject(),
                    ];
                }
                $notificationItem = $this->itemRepo
                    ->newQuery()
                    ->updateOrCreate(
                        [
                            'notification_id' => $notification->id,
                            'channel'         => $channel->value,
                        ],
                        [
                            'notification_template_id' => $templateModel->id,
                            'message'                  => $content->getChannelMessage($channel),
                            'status'                   => NotificationStatus::INIT,
                            'payload'                  => $payload,
                        ]
                    )
                ;
                PrepareNotificationJob::dispatch($notification, $notificationItem, $notificationData);
            }

            return $notification->fresh();
        });
    }

    protected function notificationStore(NotificationData $notificationData): Notification
    {
        $content = $notificationData->getContent();
        $data    = [
            'type'          => $notificationData->getType(),
            'title'         => $content->getTitle(),
            'subject'       => $content->getSubject(),
            'visibility'    => $notificationData->getVisibility(),
            'last_try_time' => $notificationData->getLastTryTime(),
            'max_try_count' => $notificationData->getMaxTryCount(),
        ];

        if (null !== $content->getNotificationId()) {
            return $this->notifyRepo->update($data, $content->getNotificationId());
        }

        return $this->notifyRepo->create($data);
    }

    private function cleanUpNotificationItems(Notification $notification, array $channels): void
    {
        NotificationItem::query()
            ->where('notification_id', '=', $notification->id)
            ->whereNotIn('channel', $channels)
            ->delete()
        ;
    }
}
