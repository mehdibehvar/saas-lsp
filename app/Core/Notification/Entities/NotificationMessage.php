<?php

namespace App\Core\Notification\Entities;

use App\Core\Platform\Event\Entities\Event;
use App\Core\Platform\Event\Traits\HasEvent;
use Illuminate\Database\Eloquent\Model;
use App\Core\General\Contracts\Entities\EntityMetadata;
use App\Core\General\Contracts\Entities\EntityHasMetadataTrait;

/**
 * @property-read  int $id
 * @property int $event_id
 * @property string $user_id_column
 * @property string $title
 * @property string $content_sms
 * @property string $content_mail
 * @property string $content_app
 * @property string $content_telegram
 * @property array $condition
 * @property array $payload
 * @property array $channels
 * @property boolean $is_active
 *
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 *
 * @property-read Event $event
 */
class NotificationMessage extends Model
{
    use EntityHasMetadataTrait;

    use HasEvent;

    protected $casts = [
        'condition' => 'array',
        'payload' => 'array',
        'channels' => 'array',
        'is_active' => 'boolean',
    ];


    public function metadata(): \App\Core\General\Contracts\Entities\EntityMetadata {
        return new EntityMetadata('Notification message', 'پیام اطلاع رسانی');
	}
}
