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

namespace App\Core\BPMS\Entities;

use App\Core\BPMS\Database\Factories\FollowupFactory;
use App\Core\BPMS\Entities\Casts\FollowupPayload;
use App\Core\BPMS\Enums\FollowupChannel;
use App\Core\BPMS\Enums\FollowupType;
use App\Core\BPMS\Enums\SuccessProbability;
use App\Core\User\Entities\User;
use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * @property int             $id
 * @property int             $created_by
 * @property int             $task_id
 * @property int             $before_state_id
 * @property int             $current_state_id
 * @property int             $refer_to_id
 * @property int             $success_probability
 * @property string          $result
 * @property FollowupType    $type
 * @property FollowupChannel $channel
 * @property \App\Core\BPMS\Entities\ValueObjects\FollowupPayloadObject $payload
 * @property Carbon          $next_followup_date
 * @property Carbon          $created_at
 * @property Carbon          $updated_at
 * @property Carbon          $deleted_at
 * @property Task            $task
 * @property User            $creator
 * @property ?User           $referTo
 * @property WorkflowState   $currentState
 * @property WorkflowState   $beforeState
 * Accessors
 * @property-read string $description
 */
class Followup extends BaseModel
{
    use SoftDeletes;
    use HasFactory;

    protected $table = 'bpms_followups';

    protected $guarded = ['id'];

    protected $casts = [
        'channel'             => FollowupChannel::class,
        'type'                => FollowupType::class,
        'success_probability' => SuccessProbability::class,
        'payload'             => FollowupPayload::class,
    ];

    protected $dates = ['next_followup_date'];

    protected function description(): Attribute
    {
        return Attribute::make(
            get: function (): string {
                if ($this->result) {
                    return $this->result;
                }

                if ($this->type->isNotice()) {
                    return $this->payload->get('content', '');
                }

                return '';
            },
        );
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function referTo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'refer_to_id');
    }

    public function task(): BelongsTo
    {
        return $this->belongsTo(Task::class, 'task_id');
    }

    public function currentState(): BelongsTo
    {
        return $this->belongsTo(WorkflowState::class, 'current_state_id');
    }

    public function beforeState(): BelongsTo
    {
        return $this->belongsTo(WorkflowState::class, 'before_state_id');
    }

    protected static function newFactory(): FollowupFactory
    {
        return FollowupFactory::new();
    }
}
