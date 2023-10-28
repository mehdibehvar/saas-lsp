<?php

namespace App\Core\BPMS\Entities;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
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
class FailureReason extends Model
{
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
}
