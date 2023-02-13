<?php

namespace App\Core\General\Services\Notification\Facades;

use App\Core\General\Services\Notification\NotificationServiceType;
use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Notifications\Notification as LaravelNotification;
use Illuminate\Support\Facades\Facade;

/**
 * Class NotificationService.
 *
 * @method static send(User|Collection $via, LaravelNotification $notification, string $queue = null)
 * @method static setNotificationType(NotificationServiceType $notificationServiceType): self
 * @method static sendViaAllChannels(User|Collection $via, LaravelNotification $notification, string $queue = null)
 *
 * @see \App\Core\General\Services\Notification\NotificationService
 */
class NotificationService extends Facade
{
    /**
     * Get the registered name of the component.
     *
     * @return string
     */
    protected static function getFacadeAccessor()
    {
        return 'notificationService';
    }
}
