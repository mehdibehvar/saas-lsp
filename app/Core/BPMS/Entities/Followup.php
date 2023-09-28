<?php

namespace App\Core\BPMS\Entities;

use App\Core\BPMS\Enums\FollowupChannel;
use App\Core\BPMS\Enums\FollowupType;
use App\Core\BPMS\Enums\SuccessProbability;
use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * @property-read integer $id
 *
 * @property integer $created_by
 * @property integer $task_id
 * @property integer $current_state_id
 * @property integer $next_state_id
 * @property integer $refer_to_id
 * @property integer $success_probability
 * @property string $result
 *
 * @property FollowupType $type
 * @property FollowupChannel $channel
 * @property array $payload
 *
 * @property Carbon $next_followup_date
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property Carbon $deleted_at
 *
 * @property-read Task $task
 * @property-read User $creator
 * @property-read ?User $referTo
 * @property-read WorkflowState $currentState
 * @property-read WorkflowState $nextState
 */
class Followup extends Model
{
    use SoftDeletes, HasFactory;

    protected $table = 'bpms_followups';

    protected $guarded = ['id'];

    protected $casts = [
        'channel' => FollowupChannel::class,
        'type' => FollowupType::class,
        'success_probability' => SuccessProbability::class,
        'payload' => 'array',
    ];

    protected $dates = ['next_followup_date'];

    public static function new(Task $task, FollowupType $type, array $data, ?int $userId = null): self
    {
        $followup = new self;
        $followup->created_by = $userId;
        $followup->task_id = $task->id;
        $followup->current_state_id = $task->state_id;
        $followup->next_state_id = $data['state'] ?? $task->state_id;
        $followup->refer_to_id = $data['refer_to_id'] ?? null;
        $followup->type = $type;
        $followup->next_followup_date = $data['next_followup_date'] ?? null;
        $followup->success_probability = $data['success_probability'] ?? null;
        $followup->result = $data['result'] ?? null;
        $followup->channel = $data['channel'] ?? null;
        $followup->save();

        return $followup;
    }

    public function description(): string
    {
        if ($this->result) {
            return $this->result;
        }

        if ($this->type->isNotice()) {
            return $this->payload['content'] ?? '';
        }

        return '';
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

    public function nextState(): BelongsTo
    {
        return $this->belongsTo(WorkflowState::class, 'next_state_id');
    }
}
