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

namespace App\Core\Notify\Services\EventNotification\View;

use App\Core\General\Services\BusinessEvent\EventVariableUtility;
use App\Core\General\Services\BusinessEvent\TargetUsers;
use App\Core\Notify\Enums\NotificationChannel;
use App\Core\Notify\Http\Transformers\NotificationContentTransformer;
use App\Core\Notify\Repositories\EventNotificationRepository;
use App\Core\Platform\Contracts\CustomSettingResponse;
use App\Core\Platform\Contracts\CustomSettingView;
use Illuminate\Database\Eloquent\Collection;

class EventNotificationSettingsView implements CustomSettingView
{
    public function __construct(
        private readonly EventNotificationRepository $repository
    ) {
    }

    public function handle(array $notificationNames): CustomSettingResponse
    {
        $result = new EventNotificationSettingsResponse();

        foreach ($this->getEventNotifications($notificationNames) as $eventNotification) {
            $event = $eventNotification->event;
            $data  = (array) NotificationContentTransformer::make(
                request(),
                $eventNotification->notification
            );
            $data['event_id']             = $event->id;
            $data['targetUsers']          = TargetUsers::getEventTargetUsers($event);
            $data['custom_variable_keys'] = EventVariableUtility::getVariableKeys($event);
            $data['is_active_sms']        = $this->isActiveSms($data['channels']);
            $data['is_active_email']      = $this->isActiveEmail($data['channels']);

            $result->add($eventNotification->name, (object) $data);
        }

        if ($result->isEmpty()) {
            throw new \RuntimeException('Event notification settings not found');
        }

        return $result;
    }

    private function getEventNotifications(array $notificationNames): Collection
    {
        return $this->repository
            ->whereIn('name', $notificationNames)
            ->get()
        ;
    }

    private function isActiveSms(array $channels): bool
    {
        return \in_array(NotificationChannel::SMS->value, $channels, true);
    }

    private function isActiveEmail(array $channels): bool
    {
        return \in_array(NotificationChannel::EMAIL->value, $channels, true);
    }
}
