<?php

namespace App\Core\Notify\Traits;

use App\Core\Notify\Entities\NotificationMessage;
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
