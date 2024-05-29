<?php

namespace App\Core\Notify\Entities;

use App\Core\Notify\Enums\NotificationChannel as EnumChannel;
use App\Core\Notify\Enums\NotificationStatus;
use App\Models\BaseModel;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property int $notification_template_id
 * @property int $notification_id
 * @property int $success_count
 * @property int $failed_count
 * @property string $message
 * @property array $payload
 * @property EnumChannel $channel
 * @property NotificationStatus $status
 *
 * Dates
 * @property        Carbon $created_at
 * @property        Carbon $updated_at
 * @property-read   Carbon $deleted_at
 *
 * Relations
 * @property-read NotificationTemplate $template
 * @property-read Notification $notification
 * @property-read Collection<NotificationRecipient> $recipients
 */
class NotificationItem extends BaseModel
{
    use SoftDeletes;

    protected $table = 'notify_notification_items';

    protected $guarded = ['id'];

    protected $casts = [
        'payload' => 'array',
        'channel' => EnumChannel::class,
        'status'  => NotificationStatus::class,
    ];

    public function template(): BelongsTo
    {
        return $this->belongsTo(NotificationTemplate::class, 'notification_template_id');
    }

    public function notification(): BelongsTo
    {
        return $this->belongsTo(Notification::class, 'notification_id');
    }

    public function recipients(): HasMany
    {
        return $this->hasMany(NotificationRecipient::class, 'notification_item_id');
    }
}
