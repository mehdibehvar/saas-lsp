<?php

namespace App\Core\Notify\Services\EventNotification;
use App\Core\Notify\Entities\Notification;
use App\Core\Notify\Enums\EmailTheme;
use App\Core\Notify\Enums\NotificationChannel;
use App\Core\Notify\Http\Transformers\EventTransformer;
use App\Core\Notify\Http\Transformers\NotificationContentTransformer;
use App\Core\Notify\Repositories\EventNotificationRepository;
use App\Transformers\EnumTransformer;

class NotificationDataService
{
    public EventNotificationRepository $eventNotificationRepository;
    public function __construct(
        EventNotificationRepository $eventNotificationRepository
    )
    {
        $this->eventNotificationRepository = $eventNotificationRepository;
    }

    public function collectEventNotification(array $notificationKeys): array
    {
        $request = request();
        $result = [];

        foreach ($notificationKeys as $notificationKey) {
            $eventNotification = $this->eventNotificationRepository->findByField('key', $notificationKey)->first();

            $event = $eventNotification->event;

            $eventData = (new EventTransformer($request))->transform($event);
            $eventData['condition_data'] = $eventNotification->condition;
            $notificationData = self::transformNotification($eventNotification->notification, $request);

            $result[$notificationKey] = array_merge($eventData, $notificationData);
        }
//        dd($result);
        return $result;
    }

    private static function transformNotification($notification, $request): array
    {
        $notificationChannels = (new EnumTransformer($request))
            ->transformMany(NotificationChannel::activeChannels())
            ->toArray();

        $mailThemes = (new EnumTransformer($request))
            ->transformMany(EmailTheme::cases())
            ->toArray();

        $notificationData = $notification instanceof Notification
            ? collect(NotificationContentTransformer::make($request, $notification))->toArray()
            : null;

        return [
            'notificationChannels' => $notificationChannels,
            'mailThemes' => $mailThemes,
            'notification' => $notificationData,
        ];
    }
}
