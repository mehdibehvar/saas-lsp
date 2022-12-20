<?php

namespace Modules\BPM\Entities;

use Core\User\Entities\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Modules\BPM\Entities\Workflow\WorkflowState;
use Modules\BPM\Enums\EntranceChannelType;

/**
 * @property-read int $id
 * @property-read int $owner_id
 * @property-read int $bpm_task_id
 * @property-read int $type
 * @property-read string $result
 * @property-read bool $is_done
 * @property-read int $current_workflow_state
 * @property-read int $next_workflow_state
 * @property-read int $satisfaction_rate
 * @property-read Carbon $next_action_date
 * @property-read Carbon $deadline
 * @property-read Carbon $updated_at
 * @property-read Carbon $created_at
 * */
class SubTask extends Model
{
    use HasFactory;

    protected $dates = ['next_action_date'];
    protected $table = 'bpm_subtasks';
    protected $casts = [
        'type' => EntranceChannelType::class,
        'is_done' => 'boolean',
        'deadline' => Carbon::class,
    ];

    protected static function newFactory()
    {

    }

    public static function new($task, EntranceChannelType $subTaskType, int $owner_id, string $result, ?Carbon $nextActionDate): SubTask
    {
        $action = new self;
        $action->bpm_task_id = $task->getKey();
        $action->type = $subTaskType;
        $action->owner_id = $owner_id;
        $action->result = $result;
        $action->next_action_date = $nextActionDate;
//        $action->causes('action.created', $action);
        return $action;
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class,'owner_id');
    }

    public function task(): BelongsTo
    {
        return $this->belongsTo(Task::class, 'crm_task_id');
    }
}
