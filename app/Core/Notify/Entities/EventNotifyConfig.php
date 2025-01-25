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

use App\Core\Notify\Database\Factories\EventNotifyConfigFactory;
use App\Core\Notify\Enums\NotificationChannel;
use App\Core\Platform\Event\Entities\Event;
use App\Core\Platform\Event\Traits\HasEvent;
use App\Core\User\Entities\User;
use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Carbon;

/**
 * @property int    $id
 * @property int    $creator_id
 * @property int    $event_id
 * @property string $name
 * @property string $title
 * @property string $user_id_column
 * @property string $entity_type
 * @property int    $entity_id
 * @property int    $delay_in_seconds
 * @property array  $condition
 * @property array  $payload
 * @property bool   $is_active
 * @property Carbon $created_at
 * @property Carbon $updated_at
 *
 * Accessors
 * @property array  $channels_value
 * @property string $sms_content
 * @property string $email_content
 * @property string $telegram_content
 * @property string $app_content
 * @property string $mail_theme
 * @property string $mail_title
 *
 * Relations
 * @property Event        $event
 * @property Model        $entity
 * @property EventNotifyConfigChannel[] $channels
 * @property EventNotifyConfigChannel[] $activeChannels
 * @property Notification $notification
 * @property User         $creator
 */
class EventNotifyConfig extends BaseModel
{
    use HasEvent;
    use HasFactory;

    protected $table = 'event_notify_configs';

    protected $guarded = ['id'];

    protected $casts = [
        'condition' => 'array',
        'payload'   => 'array',
        'is_active' => 'boolean',
    ];

    protected static function newFactory(): EventNotifyConfigFactory
    {
        return EventNotifyConfigFactory::new();
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class, 'event_id');
    }

    public function entity(): MorphTo
    {
        return $this->morphTo('entity');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function channels(): HasMany
    {
        return $this->hasMany(
            EventNotifyConfigChannel::class,
            'event_notify_config_id'
        );
    }

    public function activeChannels(): HasMany
    {
        return $this->channels()
            ->where('is_active', '=', true)
        ;
    }

    public function channelsValue(): Attribute
    {
        return new Attribute(
            get: function () {
                return array_column(
                    $this->activeChannels->pluck('channel')->toArray(),
                    'value'
                );
            },
        );
    }

    public function smsContent(): Attribute
    {
        return new Attribute(
            get: function () {
                return $this->channels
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
                return $this->channels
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
                return $this->channels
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
                return $this->channels
                    ->where('channel', '=', NotificationChannel::INAPP)
                    ->first()
                    ->message ?? ''
                ;
            },
        );
    }

    public function mailTheme(): Attribute
    {
        return new Attribute(
            get: function () {
                return $this->channels
                    ->where('channel', '=', NotificationChannel::EMAIL)
                    ->first()
                    ->email_theme ?? ''
                ;
            },
        );
    }

    public function mailTitle(): Attribute
    {
        return new Attribute(
            get: function () {
                return $this->channels
                    ->where('channel', '=', NotificationChannel::EMAIL)
                    ->first()
                    ->email_subject ?? ''
                    ;
            },
        );
    }

    public function delayInMinutes(): Attribute
    {
        return new Attribute(
            get: function (): int {
                return (int) floor($this->delay_in_seconds / 60);
            },
        );
    }
}
