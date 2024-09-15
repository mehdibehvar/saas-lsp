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

use App\Core\BPMS\Entities\SourceEntity;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Traits\HasSource;
use App\Core\Notify\Enums\SmsCodeTargetEvent;
use App\Models\BaseModel;
use App\Models\Contracts\BaseModelContract;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int    $id
 * @property string $code
 * @property string $entity_type
 * @property int    $entity_id
 * @property string $description
 * @property string $reply_text
 * @property int    $received_count
 *
 * Casts
 * @property SmsCodeTargetEvent $target_event
 * @property bool               $user_registration
 *
 * Dates
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property Carbon $deleted_at
 *
 * Relations
 * @property BaseModelContract                                     $entity
 * @property \Illuminate\Database\Eloquent\Collection<ReceivedSms> $receivedMessages
 * @property \Illuminate\Database\Eloquent\Collection<ReceivedSms> $smsCodes
 * @property \Illuminate\Database\Eloquent\Collection<Task>        $tasks
 */
class SmsCodeConfig extends BaseModel
{
    use HasSource;
    use SoftDeletes;

    protected $table = 'notify_sms_code_configs';

    protected $guarded = ['id'];

    protected $casts = [
        'target_event'      => SmsCodeTargetEvent::class,
        'user_registration' => 'boolean',
    ];

    public function tasks(): MorphToMany
    {
        $table = (new SourceEntity())->getTable();

        return $this->morphToMany(Task::class, 'entity', $table);
    }

    public function entity(): MorphTo
    {
        return $this->morphTo('entity', 'entity_type', 'entity_id');
    }

    public function receivedMessages(): HasMany
    {
        return $this->hasMany(ReceivedSms::class, 'code_id');
    }

    public function smsCodes(): HasMany
    {
        return $this->receivedMessages()
            ->whereNotNull('code_id')
        ;
    }
}
