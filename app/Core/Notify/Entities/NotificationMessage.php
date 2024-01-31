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

use App\Core\Platform\Event\Traits\HasEvent;
use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Carbon;

/**
 * @property-read  int    $id
 *
 * @property int    $event_id
 * @property string $user_id_column
 * @property string $title
 * @property string $content_sms
 * @property string $content_mail
 * @property string $content_app
 * @property string $content_telegram
 * @property string $entity_type
 * @property int    $entity_id
 * @property array  $condition
 * @property array  $payload
 * @property array  $channels
 * @property bool   $is_active
 * @property Carbon $created_at
 * @property Carbon $updated_at
 *
 * Accessors
 * @property-read string $mailTitle
 */
class NotificationMessage extends BaseModel
{
    use HasEvent;

    protected $guarded = ['id'];

    protected $casts = [
        'condition' => 'array',
        'payload'   => 'array',
        'channels'  => 'array',
        'is_active' => 'boolean',
    ];

    public function entity(): MorphTo
    {
        return $this->morphTo('entity');
    }

    public function getMailTitleAttribute(): string
    {
        return $this->payload['mail_title'] ?? '';
    }
}
