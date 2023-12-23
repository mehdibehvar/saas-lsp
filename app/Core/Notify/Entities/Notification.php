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

use App\Core\Notify\Database\factories\NotificationFactory;
use App\Core\Notify\Enums\NotificationStatus;
use App\Core\Notify\Enums\NotificationType;
use App\Core\Notify\Enums\NotificationVisibility;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * @property int                    $id
 * @property null|NotificationUser  $notifier
 * @property NotificationTemplate   $template
 * @property Collection             $notifiers
 * @property NotificationVisibility $visibility
 * @property NotificationType       $type
 * @property NotificationStatus     $status
 * @property string                 $title
 * @property string                 $subject
 * @property string                 $message
 * @property int                    $success_count
 * @property int                    $failed_count
 * @property int                    $max_try_count
 * @property Carbon                 $last_try_time
 * @property Carbon                 $created_at
 * @property Carbon                 $updated_at
 */
class Notification extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'notify_notifications';

    protected $guarded = ['id'];

    protected $casts = [
        'visibility'    => NotificationVisibility::class,
        'type'          => NotificationType::class,
        'status'        => NotificationStatus::class,
        'last_try_time' => 'datetime',
    ];

    public function notifier(): HasOne
    {
        return $this->hasOne(NotificationUser::class, 'notification_id');
    }

    public function notifiers(): HasMany
    {
        return $this->hasMany(NotificationUser::class, 'notification_id');
    }

    public function template(): BelongsTo
    {
        return $this->belongsTo(NotificationTemplate::class, 'notification_template_id');
    }

    public function isLastTryTimeValid(): bool
    {
        return $this->last_try_time->isPast();
    }

    protected static function newFactory(): NotificationFactory
    {
        return NotificationFactory::new();
    }
}
