<?php

namespace App\Core\BPMS\Shared\Entities;

use App\Core\General\Contracts\Entities\EntityHasMetadataTrait;
use App\Core\General\Contracts\Entities\EntityMetadata;
use App\Core\User\Entities\User;
use BPM\Shared\Entities\Task;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use BPM\Shared\Enums\EntranceChannelType;

/**
 * @property int $id
 * @property int $creator_id
 * @property int $bpm_task_id
 * @property int $type
 * @property string $result
 * @property int $current_workflow_state
 * @property int $next_workflow_state
 * @property Carbon $next_action_date
 * @property array $meta
 * @property Carbon $updated_at
 * @property Carbon $created_at
 * */
class SubTask extends Model
{
    use HasFactory;
    use EntityHasMetadataTrait;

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

	public function metadata(): \App\Core\General\Contracts\Entities\EntityMetadata {
        return new EntityMetadata('sub-task', 'تسک پیگیری');
	}
}
