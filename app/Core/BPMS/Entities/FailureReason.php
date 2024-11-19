<?php

namespace App\Core\BPMS\Entities;

use App\Core\BPMS\Database\Factories\TaskFactory;
use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property-read int $id
 *
 * @property int $workflow_id
 * @property string $reason
 *
 * @property-read Workflow $workflow
 * @property-read Collection<Task> $tasks
 */
class FailureReason extends BaseModel
{
    use HasFactory;

    protected $table = 'bpms_workflow_failure_reasons';

    protected $guarded = ['id'];

    public function workflow(): BelongsTo
    {
        return $this->belongsTo(Workflow::class, 'workflow_id');
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class, 'failure_reason_id');
    }

    protected static function newFactory(): TaskFactory
    {
        return TaskFactory::new();
    }
}
