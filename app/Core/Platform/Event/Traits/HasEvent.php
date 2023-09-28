<?php

namespace App\Core\Platform\Event\Traits;

use App\Core\Platform\Event\Entities\Event;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property-read Event $event
 */
trait HasEvent
{
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class, 'event_id');
    }
}
