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
use App\Core\BPMS\Enums\WorkflowOrdinationType;
use App\Core\BPMS\Enums\WorkflowType;
use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Enums\MediaTransformTypeEnum;
use App\Core\Media\Services\Contracts\HasCoreMedia;
use App\Core\Media\Traits\InteractsWithCoreMedia;
use App\Core\Media\Utilities\MediaTransformUtility;
use App\Core\User\Entities\User;
use App\Models\BaseModel;
use App\Models\Traits\AppendsAttributesToArray;
use App\Modules\HR\Shared\Entities\Position;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * @property int          $id
 * @property int          $workflow_manager
 * @property int          $created_by
 * @property string       $name_en
 * @property string       $name_fa
 * @property string       $welcome_message
 * @property int          $max_duration               in seconds
 * @property int          $expiration_days
 * @property WorkflowType $type
 * @property array        $distribution_plan
 * @property bool         $is_default
 * @property bool         $prevent_duplicates
 * @property bool         $merge_finals_in_one_column
 * @property bool         $fix_call_conflict
 * @property Carbon       $deleted_at
 * @property Carbon       $created_at
 * @property Carbon       $updated_at
 *
 * Relations
 * @property User                         $creator
 * @property User                         $manager
 * @property User                         $distribution_manager
 * @property Collection<WorkflowState>    $states
 * @property Collection<WorkflowVariable> $variables
 * @property Collection<Task>             $tasks
 * @property Collection<FailureReason>    $failureReasons
 * @property Collection<Position>         $allowedInitiators
 * @property Collection<User>             $ownerCandidates
 * @property Collection<User>             $dedicatedOwners
 * @property Collection<User>             $distributionManagers
 * @property Collection<User>             $authorizedImporters
 */
class Workflow extends BaseModel implements HasCoreMedia
{
    use AppendsAttributesToArray;
    use HasAttachment;
    use HasFactory;
    use InteractsWithCoreMedia;
    use SoftDeletes;

    protected $table = 'bpms_workflows';

    protected $guarded = ['id'];

    protected $casts = [
        'type'                       => WorkflowType::class,
        'distribution_plan'          => 'array',
        'is_default'                 => 'boolean',
        'prevent_duplicates'         => 'boolean',
        'merge_finals_in_one_column' => 'boolean',
        'fix_call_conflict'          => 'boolean',
    ];

    public function getAppendToArray(): array
    {
        return ['banner'];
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
                $errorMessage = \sprintf('پاسخ به سوال %s الزامی می باشد.', $item->name_fa);

                // @var WorkflowVariable $item
                return [
                    "{$prefixKeys}{$item->normalizedName()}" => $errorMessage,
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

    public function getModuleName(): string
    {
        return 'bpms';
    }

    public function manager(): BelongsTo
    {
        return $this->belongsTo(User::class, 'workflow_manager');
    }

    public function allowedInitiators(): BelongsToMany
    {
        $table = (new WorkflowOrdination())->getTable();

        return $this->belongsToMany(Position::class, $table, 'workflow_id', 'position_id')
            ->where('ordination_type', '=', WorkflowOrdinationType::AllowedInitiators)
        ;
    }

    public function ownerCandidates(): BelongsToMany
    {
        $table = (new WorkflowOrdination())->getTable();

        return $this->belongsToMany(User::class, $table, 'workflow_id', 'user_id')
            ->where('ordination_type', '=', WorkflowOrdinationType::OwnerCandidates)
        ;
    }

    public function authorizedImporters(): BelongsToMany
    {
        $table = (new WorkflowOrdination())->getTable();

        return $this->belongsToMany(User::class, $table, 'workflow_id', 'user_id')
            ->where('ordination_type', '=', WorkflowOrdinationType::AuthorizedImporters)
        ;
    }

    public function distributionManagers(): BelongsToMany
    {
        $table = (new WorkflowOrdination())->getTable();

        return $this->belongsToMany(User::class, $table, 'workflow_id', 'user_id')
            ->where('ordination_type', '=', WorkflowOrdinationType::DistributionManagers)
        ;
    }

    public function ordinations(): HasMany
    {
        return $this->hasMany(WorkflowOrdination::class, 'workflow_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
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
        return $this->variables()
            ->where('is_key', '=', true)
        ;
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class, 'workflow_id');
    }

    public function failureReasons(): HasMany
    {
        return $this->hasMany(FailureReason::class, 'workflow_id');
    }

    public function getBannerAttribute(): array
    {
        return MediaTransformUtility::handle($this, MediaCollectionEnum::BANNER, MediaTransformTypeEnum::IMAGE);
    }

    protected static function newFactory(): WorkflowFactory
    {
        return WorkflowFactory::new();
    }
}
