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
use App\Core\Notify\Enums\NotificationChannel;
use App\Core\Notify\Enums\NotificationStatus;
use App\Core\Notify\Enums\NotificationType;
use App\Core\Notify\Enums\NotificationVisibility;
use App\Models\BaseModel;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int                    $id
 * @property int                    $max_try_count
 * @property string                 $title
 * @property string                 $subject
 * @property NotificationVisibility $visibility
 * @property NotificationStatus     $status
 * @property NotificationType       $type
 *
 * Dates
 * @property Carbon $last_try_time
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property Carbon $deleted_at
 *
 * Accessors
 * @property array $channels
 * @property array $sms_content
 * @property array $email_content
 * @property array $telegram_content
 * @property array $app_content
 * @property array $mail_theme
 * @property array $mail_title
 *
 * Relations
 * @property Collection<NotificationRecipient> $recipients
 * @property Collection<NotificationItem>      $items
 */
class Notification extends BaseModel implements HasCoreMedia
{
    use HasFactory;
    use InteractsWithCoreMedia;
    use SoftDeletes;

    protected $table = 'notify_notifications';

    protected $guarded = ['id'];

    protected $casts = [
        'visibility' => NotificationVisibility::class,
        'status'     => NotificationStatus::class,
        'type'       => NotificationType::class,
    ];

    protected $dates = ['last_try_time'];

    public function channels(): Attribute
    {
        return new Attribute(
            get: function () {
                return array_column(
                    $this->items->pluck('channel')->toArray(),
                    'value'
                );
            },
        );
    }

    public function enumChannels(): Attribute
    {
        return new Attribute(
            get: function () {
                return $this->items->pluck('channel')->toArray();
            },
        );
    }

    public function smsContent(): Attribute
    {
        return new Attribute(
            get: function () {
                return $this->items
                    ->where('channel', '=', NotificationChannel::SMS)
                    ->first()
                    ->message ?? ''
                ;
            },
        );
    }

    public function emailContent(): Attribute
    {
        return new Attribute(
            get: function () {
                return $this->items
                    ->where('channel', '=', NotificationChannel::EMAIL)
                    ->first()
                    ->message ?? ''
                ;
            },
        );
    }

    public function telegramContent(): Attribute
    {
        return new Attribute(
            get: function () {
                return $this->items
                    ->where('channel', '=', NotificationChannel::TELEGRAM)
                    ->first()
                    ->message ?? ''
                ;
            },
        );
    }

    public function appContent(): Attribute
    {
        return new Attribute(
            get: function () {
                return $this->items
                    ->where('channel', '=', NotificationChannel::INAPP)
                    ->first()
                    ->message ?? ''
                ;
            },
        );
    }

    public function mailTitle(): Attribute
    {
        return new Attribute(
            get: function () {
                return $this->items
                    ->where('channel', '=', NotificationChannel::EMAIL)
                    ->first()
                    ->payload['mail_title'] ?? ''
                ;
            },
        );
    }

    public function mailTheme(): Attribute
    {
        return new Attribute(
            get: function () {
                return $this->items
                    ->where('channel', '=', NotificationChannel::INAPP)
                    ->first()
                    ->payload['mail_theme'] ?? ''
                ;
            },
        );
    }

    public function recipients(): HasMany
    {
        return $this->hasMany(NotificationRecipient::class, 'notification_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(NotificationItem::class, 'notification_id');
    }

    protected static function newFactory(): NotificationFactory
    {
        return NotificationFactory::new();
    }
}
