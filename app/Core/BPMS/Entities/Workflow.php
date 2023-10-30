<?php

namespace App\Core\BPMS\Entities;

use App\Core\Attachment\Traits\HasAttachment;
use App\Core\BPMS\DTOs\TaskDTO;
use App\Core\BPMS\Enums\StatePosition;
use App\Core\BPMS\Enums\WorkflowType;
use App\Core\BPMS\Database\Factories\WorkflowFactory;
use App\Core\General\Contracts\Entities\EntityHasMetadataTrait;
use App\Core\General\Contracts\Entities\EntityMetadata;
use App\Core\User\Entities\User;
use App\Modules\HR\Shared\Entities\Employee;
use App\Modules\HR\Shared\Entities\Position;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * @property-read integer $id
 *
 * @property integer $workflow_manager
 * @property integer $created_by
 * @property string $name_en
 * @property string $name_fa
 * @property string $banner_url
 * @property integer $max_duration in seconds
 *
 * @property WorkflowType $type
 * @property array $allowed_initiators
 * @property array $distribution_plan
 * @property boolean $is_default
 * @property boolean $active
 * @property boolean $prevent_duplicates
 * @property boolean $merge_finals_in_one_column
 *
 * @property-read Carbon $deleted_at
 * @property Carbon $created_at
 * @property Carbon $updated_at
 *
 * @property-read User $creator
 * @property-read User $manager
 * @property-read Collection<WorkflowState> $states
 * @property-read Collection<WorkflowVariable> $variables
 * @property-read Collection<Task> $tasks
 * @property-read Collection<FailureReason> $failureReasons
 */
class Workflow extends Model
{
    use EntityHasMetadataTrait, HasFactory,
        SoftDeletes, HasAttachment;

    protected $table = 'bpms_workflows';

    protected $guarded = ['id'];

    protected $casts = [
        'type' => WorkflowType::class,
        'allowed_initiators' => 'array',
        'distribution_plan' => 'array',
        'is_default' => 'boolean',
        'prevent_duplicates' => 'boolean',
        'merge_finals_in_one_column' => 'boolean',
        'active' => 'boolean',
        'is_default' => 'boolean',
        'prevent_duplicates' => 'boolean',
        'merge_finals_in_one_column' => 'boolean',
        'active' => 'boolean',
        'is_default' => 'boolean',
        'prevent_duplicates' => 'boolean',
        'merge_finals_in_one_column' => 'boolean',
        'active' => 'boolean',
        'is_default' => 'boolean',
        'prevent_duplicates' => 'boolean',
        'merge_finals_in_one_column' => 'boolean',
    ];

    protected static function newFactory()
    {
        return WorkflowFactory::new();
    }

    public function delete()
    {
        if (!$this->forceDeleting) {
            $this->active = null;
            $this->save();
        }

        return parent::delete();
    }

    public function metadata(): EntityMetadata
    {
        return new EntityMetadata('Workflow', 'فرایند');
    }

    public function getAllowedInitiators()
    {
        if (isset($this->relations['allowedInitiators']) && $this->relations['allowedInitiators']) {
            return $this->relations['allowedInitiators'];
        }

        $this->relations['allowedInitiators'] = Position::query()
            ->whereIn('name_en', $this->allowed_initiators)
            ->get(['name_fa', 'name_en']);

        return $this->relations['allowedInitiators'];
    }

    public function getDistributionPlanOwnerCandidates()
    {
        if (isset($this->relations['distributionPlanOwnerCandidates']) && $this->relations['distributionPlanOwnerCandidates']) {
            return $this->relations['distributionPlanOwnerCandidates'];
        }

        $this->relations['distributionPlanOwnerCandidates'] = Employee::query()
            ->whereIn('user_id', $this->distribution_plan['owner_candidates'] ?? [])
            ->active()
            ->select(['user_id', 'full_name'])
            ->get();

        return $this->relations['distributionPlanOwnerCandidates'];
    }

    public function hasDistributionPlan(): bool
    {
        return $this->distribution_plan &&
            (($this->distribution_plan['algorithm_1'] ?? false) || ($this->distribution_plan['algorithm_2'] ?? false)) &&
            ($this->distribution_plan['owner_candidates'] ?? false) && ($this->distribution_plan['hours'] ?? false);
    }

    public function defaultState(): ?WorkflowState
    {
        return $this->states()
            ->where('position', '=', StatePosition::Start)
            ->first();
    }

    public function variablesValidation(string $prefixKeys = '', bool $isClientSide = false): array
    {
        return $this->variables
            ->when($isClientSide, function ($query) use ($isClientSide) {
                return $query->where('display_in_client_form', '=', $isClientSide);
            })
            ->map(function ($item) use ($prefixKeys) {
                /* @var WorkflowVariable $item */
                return ["$prefixKeys{$item->normalizedName()}" => $item->validation];
            })->collapse()->toArray();
    }

    public function errorMessagesVariablesValidation(string $prefixKeys = '', bool $isClientSide = false): array
    {
        return $this->variables
            ->when($isClientSide, function ($query) use ($isClientSide) {
                return $query->where('display_in_client_form', '=', $isClientSide);
            })
            ->map(function ($item) use ($prefixKeys) {
                /* @var WorkflowVariable $item */
                return ["$prefixKeys{$item->normalizedName()}" => sprintf('پاسخ به سوال %s الزامی می باشد.', $item->name_fa)];
            })->collapse()->toArray();
    }

    public function isTimeToCallOutOfRange(string $timeToCall): bool
    {
        if (!isset($this->distribution_plan['hours'])) {
            return false;
        }
        [$start, $end] = explode('-', $timeToCall);
        foreach ($this->distribution_plan['hours'] as $day) {
            if (!isset($day['status']) || $day['status'] != 1) {
                continue;
            }
            if ($start <= $day['end'] && $end >= $day['start']) {
                return false;
            }
        }

        return true;
    }

    public function isThereATask(TaskDTO $taskData, int $ignoreTaskId = null): ?Task
    {
        return Task::query()
            ->when(!empty($ignoreTaskId), function (Builder $query) use ($ignoreTaskId) {
                $query->where('id', '!=', $ignoreTaskId);
            })
            ->whereHas('workflow', function (Builder $query) {
                $query->where('type', '=', $this->type);
            })
            ->where('entity_type', '=', $taskData->entityType)
            ->where('entity_id', '=', $taskData->entityId)
            ->where(function (Builder $query) use ($taskData) {
                $query
                    ->when(!empty($taskData->userId), function (Builder $query) use ($taskData) {
                        $query->orWhere('user_id', '=', $taskData->userId);
                    })
                    ->when(!empty($taskData->mobile), function (Builder $query) use ($taskData) {
                        $query->orWhere('mobile', '=', $taskData->mobile);
                    })
                    ->when(!empty($taskData->email), function (Builder $query) use ($taskData) {
                        $query->orWhere('email', '=', $taskData->email);
                    });
            })
            ->first();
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

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class, 'workflow_id');
    }

    public function failureReasons(): HasMany
    {
        return $this->hasMany(FailureReason::class, 'workflow_id');
    }
}
