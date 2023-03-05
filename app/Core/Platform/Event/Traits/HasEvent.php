<?php

namespace App\Core\Platform\Event\Traits;

use App\Core\Platform\Event\Entities\Event;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

trait HasEvent
{
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class, 'event_id');
    }
}
