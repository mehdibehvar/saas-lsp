<?php

declare(strict_types=1);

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
use App\Core\Notify\Enums\TimingType;
use App\Core\User\Entities\User;
use App\Models\BaseModel;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property int $creator_id
 * @property int $notification_id
 * @property int $send_group_count
 * @property int $send_group_delay
 * @property TimingType $type
 * @property array $send_to
 * @property array $reject_for
 *
 * Dates
 * @property        Carbon $start_at
 * @property        Carbon $created_at
 * @property        Carbon $updated_at
 * @property-read   Carbon $deleted_at
 *
 * Relations
 * @property Notification $notification
 * @property User $creator
 */
class MassNotification extends BaseModel implements HasCoreMedia
{
    use HasFactory;
    use SoftDeletes;
    use InteractsWithCoreMedia;

    protected $table = 'notify_mass_notifications';

    protected $guarded = ['id'];

    protected $casts = [
        'send_to' => 'array',
        'reject_for' => 'array',
        'type' => TimingType::class,
    ];

    protected $dates = ['start_at'];

    protected static function newFactory(): NotificationFactory
    {
        return NotificationFactory::new();
    }

    public function notification(): BelongsTo
    {
        return $this->belongsTo(Notification::class, 'notification_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_id');
    }
}
