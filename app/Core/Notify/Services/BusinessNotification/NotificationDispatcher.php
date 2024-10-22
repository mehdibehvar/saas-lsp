<?php

namespace App\Core\Notify\Services\BusinessNotification;


use App\Core\General\Contracts\Events\BusinessEvent;
use App\Core\Notify\Entities\EventNotification;
use App\Core\Notify\DTOs\NotificationContent;
use App\Core\Notify\DTOs\NotificationRecipientDto;
use App\Core\Notify\DTOs\NotificationData;
use App\Core\Notify\Enums\NotificationType;
use App\Core\Notify\Http\Transformers\NotificationContentTransformer;
use App\Core\Notify\Jobs\PrepareNotificationJob;
use App\Core\Platform\Event\Utilities\BusinessEventUtil;
use App\Core\User\Entities\User;
use Illuminate\Http\Request;

class NotificationDispatcher
{
    public function __construct(
        private readonly Request $request,
        private readonly NotificationChannelManager $channelManager
    ) {
    }
    public function dispatchNotifications(User $user, EventNotification $eventNotification, BusinessEvent $event): void
    {
        $notification = NotificationContentTransformer::make($this->request, $eventNotification->notification);
        $inputs = [
            'user_id' => $user->id,
            'email' => $user->email,
            'mobile' => $user->mobile,
            'username' => $user->username,
            'full_name' => $user->full_name,
        ];

        $content = (new NotificationContent($notification->channels, $notification->title))
            ->setSubject(BusinessEventUtil::applyCustomVariables($event, $notification->subject));

        $this->channelManager->sendNotifications($inputs, $content, $event, $eventNotification->notification);

        $recipient = new NotificationRecipientDto($content, $inputs);
        $notificationData = new NotificationData($content, [$recipient], NotificationType::EventBase);
        foreach ($eventNotification->notification->items as $notificationItem) {
            PrepareNotificationJob::dispatch($eventNotification->notification, $notificationItem, $notificationData)
                ->delay(now()->addMinutes($event->notificationDelay()));
        }
    }
}
