<?php

namespace App\Core\BPMS\Entities;

use App\Core\BPMS\Database\Factories\WorkflowStateFactory;
use App\Core\BPMS\Enums\WorkflowStatePosition;
use App\Core\General\Contracts\Entities\EntityHasMetadataTrait;
use App\Core\General\Contracts\Entities\EntityMetadata;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property-read int $id
 *
 * @property int $workflow_id
 * @property int $max_duration
 * @property string $name_en
 * @property string $name_fa
 * @property string $docs
 *
 * @property WorkflowStatePosition $position
 * @property array $payload
 * @property array $allowed_owners
 * @property boolean $is_active
 *
 * @property-read \Illuminate\Support\Carbon $deleted_at
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 *
 * @property Workflow $workflow
 */
class WorkflowState extends Model
{
    use EntityHasMetadataTrait, HasFactory, SoftDeletes;

    protected $table = 'bpms_workflow_states';

    protected $guarded = ['id'];

    protected $casts = [
        'position' => WorkflowStatePosition::class,
        'payload' => 'array',
        'allowed_owners' => 'array',
        'is_active' => 'boolean',
    ];

    protected static function newFactory()
    {
        return WorkflowStateFactory::new();
    }

    public function metadata(): EntityMetadata
    {
        return new EntityMetadata('Workflow state', 'مراحل فرایند');
    }

    public function workflow(): BelongsTo
    {
        return $this->belongsTo(Workflow::class, 'workflow_id');
    }
}
