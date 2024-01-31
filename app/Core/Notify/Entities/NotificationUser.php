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

use App\Core\Notify\Database\factories\NotificationUserFactory;
use App\Core\Notify\Enums\NotificationStatus;
use App\Core\Notify\Enums\NotificationType;
use App\Core\Notify\Enums\NotificationVisibility;
use App\Core\Notify\Services\Notifications\Contracts\BaseNotificationTemplate;
use App\Core\User\Entities\User;
use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

/**
 * @property int                      $id
 * @property Notification             $notification
 * @property BaseNotificationTemplate $template
 * @property User                     $user
 * @property int                      $notification_id
 * @property int                      $user_id
 * @property int                      $try_count
 * @property NotificationStatus       $status
 * @property string                   $error
 * @property null|Carbon              $sent_at
 * @property null|Carbon              $send_at
 * @property null|Carbon              $read_at
 * @property Carbon                   $created_at
 * @property Carbon                   $updated_at
 *
 * Accessors
 * @property-read string $notification_title
 * @property-read string $notification_subject
 * @property-read string $notification_message
 * @property-read string $notification_type
 * @property-read string $notification_visibility
 */
class NotificationUser extends BaseModel
{
    use HasFactory;
    use SoftDeletes;

    protected $guarded = ['id'];

    protected $table = 'notify_notifications_users';

    protected $appends = [
        'notification_title',
        'notification_subject',
        'notification_message',
        'notification_visibility',
        'notification_type',
    ];

    protected $casts = [
        'sent_at' => 'datetime',
        'send_at' => 'datetime',
        'read_at' => 'datetime',
        'status'  => NotificationStatus::class,
    ];

    public function setTemplateAttribute(BaseNotificationTemplate $value): void
    {
        $this->attributes['template'] = encrypt($value);
    }

    public function getTemplateAttribute()
    {
        return decrypt($this->attributes['template']);
    }

    public function notification(): BelongsTo
    {
        return $this->belongsTo(Notification::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getNotificationTitleAttribute(): ?string
    {
        if (null === $this->notification) {
            return null;
        }

        return $this->notification->title;
    }

    public function getNotificationSubjectAttribute(): ?string
    {
        if (null === $this->notification) {
            return null;
        }

        return $this->notification->subject;
    }

    public function getNotificationMessageAttribute(): ?string
    {
        if (null === $this->template) {
            return null;
        }

        return $this->template->setUser(Auth::user())->parse();
    }

    public function getNotificationVisibilityAttribute(): ?NotificationVisibility
    {
        if (null === $this->notification) {
            return null;
        }

        return $this->notification->visibility;
    }

    public function getNotificationTypeAttribute(): ?NotificationType
    {
        if (null === $this->notification) {
            return null;
        }

        return $this->notification->type;
    }

    public function isReachToMaxTryCount(): bool
    {
        return $this->try_count >= $this->notification->max_try_count;
    }

    public function isLastTryTimePast(): bool
    {
        return $this->notification->isLastTryTimePast();
    }

    protected static function newFactory(): NotificationUserFactory
    {
        return NotificationUserFactory::new();
    }
}
