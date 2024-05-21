<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Core\BPMS\Entities;

use App\Core\Attachment\Traits\HasAttachment;
use App\Core\BPMS\Database\Factories\WorkflowFactory;
use App\Core\BPMS\DTOs\TaskDTO;
use App\Core\BPMS\Enums\StatePosition;
use App\Core\BPMS\Enums\WorkflowType;
use App\Core\User\Entities\User;
use App\Models\BaseModel;
use App\Modules\HR\Shared\Entities\Employee;
use App\Modules\HR\Shared\Entities\Position;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * @property int          $id
 * @property int          $workflow_manager
 * @property int          $created_by
 * @property string       $name_en
 * @property string       $name_fa
 * @property string       $banner_url
 * @property int          $max_duration               in seconds
 * @property int          $expiration_days
 * @property WorkflowType $type
 * @property array        $allowed_initiators
 * @property array        $distribution_plan
 * @property bool         $is_default
 * @property bool         $prevent_duplicates
 * @property bool         $merge_finals_in_one_column
 * @property Carbon       $deleted_at
 * @property Carbon       $created_at
 * @property Carbon       $updated_at
 *
 * Relations
 * @property User                         $creator
 * @property User                         $manager
 * @property Collection<WorkflowState>    $states
 * @property Collection<WorkflowVariable> $variables
 * @property Collection<Task>             $tasks
 * @property Collection<FailureReason>    $failureReasons
 */
class Workflow extends BaseModel
{
    use HasAttachment;
    use HasFactory;
    use SoftDeletes;
    use HasAttachment;
    use InteractsWithCoreMedia;

    protected $table = 'bpms_workflows';

    protected $guarded = ['id'];

    protected $casts = [
        'type'                       => WorkflowType::class,
        'allowed_initiators'         => 'array',
        'distribution_plan'          => 'array',
        'is_default'                 => 'boolean',
        'prevent_duplicates'         => 'boolean',
        'merge_finals_in_one_column' => 'boolean',
    ];

    public function getAllowedInitiators()
    {
        if (isset($this->relations['allowedInitiators']) && $this->relations['allowedInitiators']) {
            return $this->relations['allowedInitiators'];
        }

        $this->relations['allowedInitiators'] = Position::query()
            ->whereIn('name_en', $this->allowed_initiators)
            ->get(['name_fa', 'name_en'])
        ;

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
        return $this->distribution_plan
            && (($this->distribution_plan['algorithm_1'] ?? false) || ($this->distribution_plan['algorithm_2'] ?? false))
            && ($this->distribution_plan['owner_candidates'] ?? false) && ($this->distribution_plan['hours'] ?? false);
    }

    public function defaultState(): ?WorkflowState
    {
        return $this->states()
            ->where('position', '=', StatePosition::Start)
            ->first()
        ;
    }

    public function variablesValidation(string $prefixKeys = '', bool $isClientSide = false): array
    {
        return $this->variables
            ->when($isClientSide, static function ($query) use ($isClientSide) {
                return $query->where('display_in_client_form', '=', $isClientSide);
            })
            ->map(static function ($item) use ($prefixKeys) {
                // @var WorkflowVariable $item
                return [
                    "{$prefixKeys}{$item->normalizedName()}" => $item->validation,
                ];
            })->collapse()->toArray()
        ;
    }

    public function errorMessagesVariablesValidation(string $prefixKeys = '', bool $isClientSide = false): array
    {
        return $this->variables
            ->when($isClientSide, static function ($query) use ($isClientSide) {
                return $query->where('display_in_client_form', '=', $isClientSide);
            })
            ->map(static function ($item) use ($prefixKeys) {
                // @var WorkflowVariable $item
                return [
                    "{$prefixKeys}{$item->normalizedName()}" => sprintf('پاسخ به سوال %s الزامی می باشد.', $item->name_fa),
                ];
            })->collapse()->toArray()
        ;
    }

    public function isTimeToCallOutOfRange(string $timeToCall): bool
    {
        if (!isset($this->distribution_plan['hours'])) {
            return false;
        }
        list($start, $end) = explode('-', $timeToCall);
        foreach ($this->distribution_plan['hours'] as $day) {
            if (!isset($day['status']) || 1 !== $day['status']) {
                continue;
            }
            if ($start <= $day['end'] && $end >= $day['start']) {
                return false;
            }
        }

        return true;
    }

    public function isThereATask(TaskDTO $taskData, ?int $ignoreTaskId = null): ?Task
    {
        return Task::query()
            ->when(null !== $ignoreTaskId, static function (Builder $query) use ($ignoreTaskId): void {
                $query->where('id', '!=', $ignoreTaskId);
            })
            ->whereHas('workflow', function (Builder $query): void {
                $query->where('type', '=', $this->type);
            })
            ->where('entity_type', '=', $taskData->entityType)
            ->where('entity_id', '=', $taskData->entityId)
            ->relatedTask($taskData->userId, $taskData->mobile, $taskData->email)
            ->first()
        ;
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

    public function primaryVariable(): HasMany
    {
        return $this->variables()->where('is_key', '=', true);
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class, 'workflow_id');
    }

    public function failureReasons(): HasMany
    {
        return $this->hasMany(FailureReason::class, 'workflow_id');
    }

    public function getModuleName(): string
    {
        return 'bpms';
    }

    protected static function newFactory()
    {
        return WorkflowFactory::new();
    }
}
