<?php

namespace Modules\BPM\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Modules\BPM\Enums\EntranceChannelType;
use Modules\User\Entities\User;

class SubTask extends Model
{
    use HasFactory;

    protected $dates = ['next_action_date'];
    protected $table = 'bpm_actions';
    protected $casts = [
        'type' => EntranceChannelType::class,
        'is_done' => 'boolean',
    ];

    protected static function newFactory()
    {

    }

    public static function new($task, EntranceChannelType $subTaskType, int $owner_id, string $result, ?Carbon $nextActionDate): SubTask
    {
        $action = new self;
        $action->crm_task_id = $task->getKey();
        $action->type = $subTaskType;
        $action->owner_id = $owner_id;
        $action->result = $result;
        $action->next_action_date = $nextActionDate;
        $action->causes('action.created', $action);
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
