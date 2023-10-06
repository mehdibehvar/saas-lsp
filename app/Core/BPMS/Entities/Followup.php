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

    public function taskChangesLog(): string
    {
        if (!isset($this->payload['changes'])) {
            return '';
        }
        $persianMap = Task::toPersianAttributes();
        $beforeUpdate = $this->payload['changes']['from'];
        $changesLog = '';
        foreach ($this->payload['changes']['to'] as $key => $changed) {
            if (isset($beforeUpdate[$key]) && $changed == $beforeUpdate[$key]) {
                continue;
            }

            if (isset($beforeUpdate[$key]) && is_array($beforeUpdate[$key])) {
                foreach ($beforeUpdate[$key] as $k => $value) {
                    $to = $changed[$k] ?? 'null';
                    if ($value == $to) {
                        continue;
                    }
                    $changesLog .= "$k: \"$value\" >>> \"$to\" <br />" . PHP_EOL;
                }
                continue;
            }

            if (is_array($changed) && !isset($beforeUpdate[$key])) {
                foreach ($changed as $g => $value) {
                    $changesLog .= "$g: null >>> \"$value\" <br />" . PHP_EOL;
                }
                continue;
            }

            $from = $beforeUpdate[$key] ?? 'null';
            $to = $changed;
            $name = $persianMap[$key] ?? $key;

            $changesLog .= sprintf("%s <span class='text-primary-70'>$name</span> %s <span class='text-danger-70'>$from</span> %s <span class='text-success-70'>$to</span> %s <br />", 'مقدار', 'از', 'به', 'تغییر کرد.') . PHP_EOL;
        }


        return $changesLog;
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
