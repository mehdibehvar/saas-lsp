<?php

namespace App\Core\Notify\Traits;

use App\Core\Notify\Entities\EventNotifyConfig;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Collection;

/**
* @property Collection|EventNotifyConfig[] $eventNotifyConfigs
*/
trait HasEventNotifyConfig
{
    public function eventNotifyConfigs(): MorphMany
    {
        return $this->morphMany(EventNotifyConfig::class, 'entity');
    }
}
