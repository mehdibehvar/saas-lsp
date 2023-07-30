<?php

namespace App\Core\Notification\Traits;

use App\Core\Notification\Entities\NotificationMessage;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Collection;

/**
* @property Collection|NotificationMessage[] $notificationMessages
*/
trait HasNotificationMessage
{
    public function notificationMessages(): MorphMany
    {
        return $this->morphMany(NotificationMessage::class, 'entity');
    }
}
