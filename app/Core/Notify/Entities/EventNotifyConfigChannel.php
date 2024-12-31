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

use App\Core\Notify\Database\factories\EventNotifyConfigChannelFactory;
use App\Core\Notify\Enums\EmailTheme;
use App\Core\Notify\Enums\NotificationChannel;
use App\Core\User\Entities\User;
use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int    $id
 * @property int    $event_notify_config_id
 * @property string $notification_template_id
 * @property string $email_subject
 * @property EmailTheme $email_theme
 * @property NotificationChannel $channel
 * @property string $message
 *
 * @property Carbon $created_at
 * @property Carbon $updated_at
 *
 * Relations
 * @property Model        $entity
 * @property Notification $notification
 * @property User         $creator
 */
class EventNotifyConfigChannel extends BaseModel
{
    use HasFactory;

    protected $table = 'event_notify_config_channels';

    protected $guarded = ['id'];

    protected $casts = [
        'email_theme' => EmailTheme::class,
        'channel' => NotificationChannel::class,
    ];

    public static function newFactory(): EventNotifyConfigChannelFactory
    {
        return EventNotifyConfigChannelFactory::new();
    }
    public function eventNotifyConfig(): BelongsTo
    {
        return $this->belongsTo(EventNotifyConfig::class, 'event_notify_config_id');
    }

    public function template(): BelongsTo
    {
        return $this->belongsTo(NotificationTemplate::class, 'notification_template_id');
    }
}
