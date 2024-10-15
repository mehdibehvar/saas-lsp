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

namespace App\Core\ActionLog\Entities;

use App\Core\ActionLog\Enums\ActionLogType;
use App\Core\ActionLog\Utilities\ParseUserAgent;
use App\Core\User\Entities\User;
use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Carbon;

/**
 * @property int           $id
 * @property int           $user_id
 * @property string        $entity_type
 * @property int           $entity_id
 * @property ActionLogType $action
 * @property int           $value
 * @property array         $info
 * @property Carbon created_at
 * @property Carbon deleted_at
 *
 * Relations:
 * @property User $user
 */
class ActionLog extends BaseModel
{
    protected $table = 'core_action_logs';

    protected $guarded = ['id'];

    protected $casts = [
        'action' => ActionLogType::class,
        'info'   => 'array',
    ];

    public static function add(int $user_id, BaseModel $model, int $action, ?int $value = null): self
    {
        $log          = new self();
        $log->user_id = $user_id;
        $log->entity()->associate($model);
        $log->action = $action;
        $log->value  = $value;
        $log->info   = array_merge([
            'ip' => request()->ip(),
        ], ParseUserAgent::fromRequest(request()));

        return $log;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function entity(): MorphTo
    {
        return $this->morphTo('entity');
    }
}
