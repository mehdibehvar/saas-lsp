<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Core\Notify\Entities;

use App\Core\Media\Services\Contracts\HasCoreMedia;
use App\Core\Media\Traits\InteractsWithCoreMedia;
use App\Core\Notify\Database\factories\NotificationFactory;
use App\Core\Notify\Enums\NotificationStatus;
use App\Core\Notify\Enums\NotificationVisibility;
use App\Core\Notify\Enums\NotificationType;
use App\Models\BaseModel;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property int $max_try_count
 * @property string $title
 * @property string $subject
 * @property NotificationVisibility $visibility
 * @property NotificationStatus $status
 * @property NotificationType $type
 *
 * Dates
 * @property        Carbon $last_try_time
 * @property        Carbon $created_at
 * @property        Carbon $updated_at
 * @property-read   Carbon $deleted_at
 *
 * Accessors
 * @property-read array $channels
 *
 * Relations
 * @property Collection<NotificationRecipient> $recipients
 * @property Collection<NotificationItem> $items
 */
class Notification extends BaseModel implements HasCoreMedia
{
    use HasFactory;
    use SoftDeletes;
    use InteractsWithCoreMedia;

    protected $table = 'notify_notifications';

    protected $guarded = ['id'];

    protected $casts = [
        'visibility' => NotificationVisibility::class,
        'status'     => NotificationStatus::class,
        'type'       => NotificationType::class,
    ];

    protected $dates = ['last_try_time'];

    protected static function newFactory(): NotificationFactory
    {
        return NotificationFactory::new();
    }

    public function getChannelsAttribute(): array
    {
        return array_column(
            $this->items->pluck('channel')->toArray(),
            'value'
        );
    }

    public function isLastTryTimePast(): bool
    {
        return $this->last_try_time->isPast();
    }

    public function recipients(): HasMany
    {
        return $this->hasMany(NotificationRecipient::class, 'notification_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(NotificationItem::class, 'notification_id');
    }
}
