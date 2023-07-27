<?php

namespace App\Core\BPMS\Entities;

use App\Core\BPMS\Enums\WorkflowType;
use App\Core\BPMS\Database\Factories\WorkflowFactory;
use App\Core\General\Contracts\Entities\EntityHasMetadataTrait;
use App\Core\General\Contracts\Entities\EntityMetadata;
use App\Core\User\Entities\User;
use App\Modules\HR\Shared\Entities\Position;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * @property-read int $id
 *
 * @property int $created_by
 * @property string $name_en
 * @property string $name_fa
 * @property integer $max_duration
 * @property bool $has_success_probability
 *
 * @property WorkflowType $type
 * @property array $allowed_initiators
 * @property array $workflow_managers
 * @property array $failure_reasons
 *
 * @property-read Carbon $deleted_at
 * @property Carbon $created_at
 * @property Carbon $updated_at
 *
 * @property-read User $creator
 * @property-read User $manager
 * @property-read Collection|WorkflowState[] $states
 * @property-read Collection|WorkflowVariable[] $variables
 */
class Workflow extends Model
{
    use EntityHasMetadataTrait, HasFactory, SoftDeletes;

    protected $table = 'bpms_workflows';

    protected $guarded = ['id'];

    protected $casts = [
        'type' => WorkflowType::class,
        'allowed_initiators' => 'array',
        'workflow_managers' => 'array',
        'failure_reasons' => 'array',
        'has_success_probability' => 'boolean',
    ];

    protected static function newFactory()
    {
        return WorkflowFactory::new();
    }

    public function metadata(): EntityMetadata
    {
        return new EntityMetadata('Workflow', 'فرایند');
    }

    public function getAllowedInitiators()
    {
        return count($this->allowed_initiators) > 0 ? Position::query()
            ->whereIn('name_en', $this->allowed_initiators)
            ->get(['name_fa', 'name_en']) : [];
    }

    public function getManagers()
    {
        return count($this->workflow_managers) > 0 ? Position::query()
            ->whereIn('name_en', $this->workflow_managers)
            ->get(['name_fa', 'name_en']) : [];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function manager(): BelongsTo
    {
        return $this->belongsTo(User::class, 'workflow_manager');
    }

    public function states(): HasMany
    {
        return $this->hasMany(WorkflowState::class, 'workflow_id');
    }

    public function variables(): HasMany
    {
        return $this->hasMany(WorkflowVariable::class, 'workflow_id');
    }
}
