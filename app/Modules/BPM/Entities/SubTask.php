<?php

namespace Modules\BPM\Entities;

use Core\User\Entities\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Modules\BPM\Enums\EntranceChannelType;

/**
 * @property-read int $id
 * @property-read int $creator_id
 * @property-read int $bpm_task_id
 * @property-read int $type
 * @property-read string $result
 * @property-read int $current_workflow_state
 * @property-read int $next_workflow_state
 * @property-read Carbon $next_action_date
 * @property-read array $meta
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
        'deadline' => Carbon::class,
    ];

    public static function new($task, EntranceChannelType $subTaskType, int $creatorId, string $result, ?Carbon $nextActionDate): SubTask
    {
        $action = new self;
        $action->bpm_task_id = $task->getKey();
        $action->type = $subTaskType;
        $action->creator_id = $creatorId;
        $action->result = $result;
        $action->next_action_date = $nextActionDate;
        return $action;
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function task(): BelongsTo
    {
        return $this->belongsTo(Task::class, 'bpm_task_id');
    }
}
