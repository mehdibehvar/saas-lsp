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
use App\Core\User\Entities\User;
use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Carbon;

/**
 * @property int    $id
 * @property int    $creator_id
 * @property int    $event_id
 * @property int    $notification_id
 * @property string $name
 * @property string $user_id_column
 * @property string $entity_type
 * @property int    $entity_id
 * @property array  $condition
 * @property array  $payload
 * @property bool   $is_active
 * @property Carbon $created_at
 * @property Carbon $updated_at
 *
 * Relations
 * @property Model        $entity
 * @property Notification $notification
 * @property User         $creator
 */
class EventNotification extends BaseModel
{
    use HasEvent;

    protected $table = 'event_notification_configs';

    protected $guarded = ['id'];

    protected $casts = [
        'condition' => 'array',
        'payload'   => 'array',
        'is_active' => 'boolean',
    ];

    public function notification(): BelongsTo
    {
        return $this->belongsTo(Notification::class, 'notification_id');
    }

    public function entity(): MorphTo
    {
        return $this->morphTo('entity');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_id');
    }
}
