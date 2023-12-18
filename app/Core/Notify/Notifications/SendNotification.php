<?php

namespace App\Core\Notify\Notifications;

use Illuminate\Support\Facades\Facade;
use App\Core\Notify\Notifications\Contracts\NotificationChannelInterface;

/**
 * @method NotificationChannelInterface channel(string $channel = null)
 */
class SendNotification extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return NotificationManager::class;
    }
}
