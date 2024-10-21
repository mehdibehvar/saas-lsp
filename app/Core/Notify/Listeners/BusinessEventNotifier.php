<?php

declare(strict_types=1);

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
use App\Core\Notify\DTOs\NotificationContent;
use App\Core\Notify\DTOs\NotificationData;
use App\Core\Notify\DTOs\NotificationRecipientDto;
use App\Core\Notify\Entities\EventNotification;
use App\Core\Notify\Enums\NotificationType;
use App\Core\Notify\Http\Transformers\NotificationContentTransformer;
use App\Core\Notify\Jobs\PrepareNotificationJob;
use App\Core\Notify\Utilities\NotificationChannelChecker;
use App\Core\Platform\Event\Entities\Event;
use App\Core\Platform\Event\Utilities\BusinessEventUtil;
use App\Core\User\Entities\User;
use App\Models\BaseModel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Http\Request;

class BusinessEventNotifier implements ShouldQueue
{
    use Dispatchable;
    use Queueable;

    public function __construct(private readonly Request $request)
    {
    }

    public function handle(BusinessEvent $businessEvent): void
    {
        $currentEvent = BusinessEventUtil::getEvent(\get_class($businessEvent));
        if (null === $currentEvent || !BusinessEventUtil::validateEntityVarName($businessEvent)) {
            return;
        }

        $eventEntity        = BusinessEventUtil::getEntity($businessEvent);
        $eventNotifications = $this->getNotifications($currentEvent, $eventEntity);
        $this->validateNotifications($eventNotifications, $businessEvent, $currentEvent);
    }

    private function getNotifications(
        Event $currentEvent,
        null|BaseModel|Model $eventEntity
    ): Collection {
        return EventNotification::query()
            ->where('event_id', '=', $currentEvent->id)
            ->where(static function (Builder $query) use ($eventEntity): void {
                $query->whereNull('entity_type')
                    ->when($eventEntity, static function (Builder $query) use ($eventEntity): void {
                        $query->orWhere(static function (Builder $query) use ($eventEntity): void {
                            $query->where('entity_type', '=', $eventEntity->getMorphClass())
                                ->where('entity_id', '=', $eventEntity->getKey())
                            ;
                        });
                    })
                ;
            })
            ->where('is_active', '=', true)
            ->get()
        ;
    }

    private function validateNotifications(
        Collection    $eventNotifications,
        BusinessEvent $notificationEvent,
        Event         $currentEvent
    ): void {
        /** @var EventNotification $eventNotification */
        foreach ($eventNotifications as $eventNotification) {
            $targetUser = BusinessEventUtil::getTargetUser(
                $notificationEvent,
                $currentEvent,
                $eventNotification->user_id_column
            );
            if (null === $targetUser) {
                continue;
            }

            $result = BusinessEventUtil::areRequireConditionTrue(
                $notificationEvent,
                $eventNotification->condition
            );
            if (!$result) {
                continue;
            }

            $this->sendNotifications($targetUser, $eventNotification, $notificationEvent);
        }
    }

    private function sendNotifications(
        User              $user,
        EventNotification $eventNotification,
        BusinessEvent     $event,
    ): void {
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
        if (NotificationChannelChecker::canSmsBeSent($inputs, $notification->channels)) {
            $content->setSmsContent(BusinessEventUtil::applyCustomVariables($event, $notification->content_sms));
        }
        if (NotificationChannelChecker::canEmailBeSent($inputs, $notification->channels)) {
            $content
                ->setMailContent(BusinessEventUtil::applyCustomVariables($event, $notification->content_mail))
                ->setMailTheme($notification->mail_theme);
        }
        if (NotificationChannelChecker::canTelegramMessageBeSent($inputs, $notification->channels)) {
            $content->setTelegramContent(BusinessEventUtil::applyCustomVariables($event, $notification->content_telegram));
        }
        if (NotificationChannelChecker::canInAppNotificationBeSent($inputs, $notification->channels)) {
            $content->setAppContent(BusinessEventUtil::applyCustomVariables($event, $notification->content_app));
        }

        $recipient = new NotificationRecipientDto($content, $inputs);
        $notificationData = new NotificationData($content, [$recipient], NotificationType::EventBase);
        foreach ($eventNotification->notification->items as $notificationItem) {
            PrepareNotificationJob::dispatch($eventNotification->notification, $notificationItem, $notificationData)
            ->delay(now()->addMinutes($event->notificationDelay()));
        }
    }
}
