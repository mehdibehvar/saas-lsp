<?php

namespace App\Core\Notify\Traits;

use App\Core\Notify\Entities\EventNotification;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Collection;

/**
* @property Collection|EventNotification[] $eventNotifications
*/
trait HasEventNotification
{
    public function eventNotifications(): MorphMany
    {
        return $this->morphMany(EventNotification::class, 'entity');
    }
}
