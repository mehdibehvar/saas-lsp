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

namespace App\Core\Notify\Listeners;

use App\Core\General\Contracts\Events\BusinessEvent;
use App\Core\Notify\Entities\EventNotification;
use App\Core\Notify\Repositories\EventNotificationRepository;
use App\Core\Notify\Services\EventNotification\EventNotificationService;
use App\Core\Platform\Event\Entities\Event;
use App\Core\Platform\Event\Utilities\BusinessEventUtil;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class BusinessEventNotifier implements ShouldQueue
{
    use Dispatchable;
    use Queueable;

    public function __construct(
        private readonly EventNotificationService $manager,
        private readonly EventNotificationRepository $repository
    ) {
    }

    public function handle(BusinessEvent $businessEvent): void
    {
        $currentEvent = BusinessEventUtil::getEvent(\get_class($businessEvent));
        if (null === $currentEvent || !BusinessEventUtil::validateEntityVarName($businessEvent)) {
            return;
        }

        $eventEntity        = BusinessEventUtil::getEntity($businessEvent);
        $eventNotifications = $this->repository->getNotifications($currentEvent, $eventEntity);

        foreach ($eventNotifications as $eventNotification) {
            $this->handleEventNotification(
                businessEvent: $businessEvent,
                eventNotification: $eventNotification,
                currentEvent: $currentEvent,
            );
        }
    }

    private function handleEventNotification(
        BusinessEvent $businessEvent,
        EventNotification $eventNotification,
        Event $currentEvent,
    ): void {
        $targetUser = BusinessEventUtil::getTargetUser(
            businessEvent: $businessEvent,
            currentEvent : $currentEvent,
            userIdColumn : $eventNotification->user_id_column
        );

        if (null === $targetUser) {
            return;
        }

        if (!$this->checkEventConditions($businessEvent, $eventNotification)) {
            return;
        }

        $this->manager->sendNotification($eventNotification, $businessEvent, $targetUser);
    }

    private function checkEventConditions(
        BusinessEvent $businessEvent,
        EventNotification $eventNotification
    ): bool {
        return BusinessEventUtil::areRequireConditionTrue(
            $businessEvent,
            $eventNotification->condition
        );
    }
}
