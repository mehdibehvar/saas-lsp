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

use App\Core\Notify\Database\Factories\NotificationUserFactory;
use App\Core\Notify\Enums\NotificationRecipientStatus;
use App\Core\Notify\Enums\NotificationStatus;
use App\Core\Notify\Services\Notification\Contracts\BaseNotificationTemplate;
use App\Core\User\Entities\User;
use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * @property int                $id
 * @property int                $notification_id
 * @property int                $notification_item_id
 * @property int                $channel_id
 * @property int                $user_id
 * @property string             $email
 * @property string             $mobile
 * @property string             $telegram_chat_id
 * @property int                $try_count
 * @property string             $error
 * @property NotificationStatus $status
 * @property array              $recipient_data
 *
 * Dates
 * @property ?Carbon $sent_at
 * @property ?Carbon $send_at
 * @property ?Carbon $read_at
 * @property Carbon  $created_at
 * @property Carbon  $updated_at
 * @property Carbon  $deleted_at
 *
 * Accessors
 * @property BaseNotificationTemplate $template
 * @property array                    $all_recipient_data
 *
 * Relations
 * @property Notification     $notification
 * @property NotificationItem $item
 * @property User             $user
 */
class NotificationRecipient extends BaseModel
{
    use HasFactory;
    use SoftDeletes;

    protected $guarded = ['id'];

    protected $table = 'notify_notifications_recipients';

    protected $casts = [
        'status'         => NotificationRecipientStatus::class,
        'recipient_data' => 'array',
    ];

    protected $dates = [
        'sent_at',
        'send_at',
        'read_at',
    ];

    public function setTemplateAttribute(BaseNotificationTemplate $value): void
    {
        $this->attributes['template'] = encrypt($value);
    }

    public function getTemplateAttribute()
    {
        return decrypt($this->attributes['template']);
    }

    public function allRecipientData(): Attribute
    {
        return new Attribute(
            get: function () {
                return array_merge(
                    [
                        'email'            => $this->email,
                        'mobile'           => $this->mobile,
                        'telegram_chat_id' => $this->telegram_chat_id,
                        'user_id'          => $this->user_id,
                    ],
                    $this->recipient_data
                );
            },
        );
    }

    public function isReachToMaxTryCount(): bool
    {
        return $this->try_count >= $this->notification->max_try_count;
    }

    public function isLastTryTimePast(): bool
    {
        return $this->notification->last_try_time->isPast();
    }

    public function notification(): BelongsTo
    {
        return $this->belongsTo(Notification::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(NotificationItem::class, 'notification_item_id');
    }

    protected static function newFactory(): NotificationUserFactory
    {
        return NotificationUserFactory::new();
    }
}
