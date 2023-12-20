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

use App\Core\Notify\Enums\NotificationTemplateType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int                      $id
 * @property NotificationTemplateType $type
 * @property string                   $name
 * @property string                   $identifier
 * @property array                    $vars
 */
class NotificationTemplate extends Model
{
    use SoftDeletes;

    protected $table = 'notify_notification_templates';

    protected $guarded = ['id'];

    protected $casts = [
        'type' => NotificationTemplateType::class,
        'vars' => 'json',
    ];

    public function notification(): HasOne
    {
        return $this->hasOne(Notification::class);
    }
}
