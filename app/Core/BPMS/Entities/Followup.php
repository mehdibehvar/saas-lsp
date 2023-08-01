<?php

namespace App\Core\BPMS\Entities;

use App\Core\BPMS\Enums\FollowupChannel;
use App\Core\BPMS\Enums\FollowupType;
use App\Core\BPMS\Enums\StatePosition;
use App\Core\BPMS\Enums\TaskPriority;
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

    protected $table = 'bpms_tasks';

    protected $guarded = ['id'];

    protected $casts = [
        'current_state_position' => StatePosition::class,
        'priority' => TaskPriority::class,
        'current_success_probability' => 'boolean',
        'failure_reasons' => 'array',
        'variable_values' => 'array',
        'payload' => 'array',
    ];

    protected $dates = ['next_followup_date'];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function workflow(): BelongsTo
    {
        return $this->belongsTo(Workflow::class, 'workflow_id');
    }

    public function state(): BelongsTo
    {
        return $this->belongsTo(WorkflowState::class, 'workflow_state_id');
    }
}
