<?php

namespace App\Core\Notify\Utilities;

use App\Core\General\Contracts\Events\BusinessEvent;
use App\Core\Platform\Event\Entities\Event;
use App\Core\Platform\Event\Utilities\BusinessEventUtil;

class EventDataUtility
{
    /**
     * Fetch structured data for a specific event.
     *
     * @param int $eventId
     * @return array
     */
    public static function getEventData(int $eventId): array
    {
        $event = Event::query()->find($eventId);

        if (!$event || !BusinessEventUtil::eventIsValid($event)) {
            throw new \InvalidArgumentException('Invalid event.');
        }

        return [
            'event' => $event,
            'events' => self::getAllEvents(),
            'columns' => $event->payload['columns'] ?? [],
            'conditions' => self::getConditions($event),
            'customVariableKeys' => self::getCustomVariableKeys($event),
            'notificationChannels' => self::getNotificationChannels(),
            'mailThemes' => self::getMailThemes(),
            'notification' => self::transformNotification($event),
        ];
    }

    /**
     * Retrieve all business events.
     *
     * @return array
     */
    private static function getAllEvents(): array
    {
        return BusinessEventUtil::getEvents(BusinessEvent::class);
    }

    /**
     * Retrieve conditions for the event.
     *
     * @param Event $event
     * @return array
     */
    private static function getConditions(Event $event): array
    {
        return BusinessEventUtil::getConditions($event);
    }

    /**
     * Retrieve custom variable keys for the event.
     *
     * @param Event $event
     * @return array
     */
    private static function getCustomVariableKeys(Event $event): array
    {
        return BusinessEventUtil::getCustomVariableKeys($event);
    }

}
