<?php

namespace App\Core\Notification\Entities;

use App\Core\Platform\Event\Traits\HasEvent;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * @property-read  int $id
 * @property int $event_id
 * @property string $user_id_column
 * @property string $title
 * @property string $content_sms
 * @property string $content_mail
 * @property string $content_app
 * @property string $content_telegram
 *
 * @property string $entity_type
 * @property int $entity_id
 *
 * @property array $condition
 * @property array $payload
 * @property array $channels
 * @property boolean $is_active
 *
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 */
class NotificationMessage extends Model
{
    use HasEvent;

    protected $casts = [
        'condition' => 'array',
        'payload' => 'array',
        'channels' => 'array',
        'is_active' => 'boolean',
    ];

    public function entity(): MorphTo
    {
        return $this->morphTo('entity');
    }
}
