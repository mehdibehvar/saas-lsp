<?php

namespace App\Core\Event\Traits;

use App\Core\Event\Entities\Event;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

trait HasEvent
{
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class, 'event_id');
    }
}
