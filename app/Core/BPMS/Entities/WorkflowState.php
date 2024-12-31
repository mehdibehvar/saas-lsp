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

use App\Core\AutoAction\Traits\HasAutoAction;
use App\Core\BPMS\Database\Factories\WorkflowStateFactory;
use App\Core\BPMS\Enums\DelayedActionType;
use App\Core\BPMS\Enums\StateOrdinationType;
use App\Core\BPMS\Enums\StatePosition;
use App\Core\Notify\Traits\HasEventNotifyConfig;
use App\Models\BaseModel;
use App\Modules\HR\Shared\Entities\Position;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * @property int    $id
 * @property int    $workflow_id
 * @property int    $max_duration in seconds
 * @property int    $max_delayed  in seconds
 * @property string $name_en
 * @property string $name_fa
 * @property string $docs
 * @property int    $order
 *
 * Casts
 * @property StatePosition      $position
 * @property ?DelayedActionType $delayed_action_type
 * @property array              $payload
 * @property array              $failure_reasons
 * @property bool               $is_active
 * @property bool               $has_success_probability
 *
 * Dates
 * @property Carbon $deleted_at
 * @property Carbon $created_at
 * @property Carbon $updated_at
 *
 * Relations
 * @property Workflow                     $workflow
 * @property Collection<Task>             $tasks
 * @property Collection<WorkflowVariable> $variables
 * @property Collection<Position>         $allowedOwners
 */
class WorkflowState extends BaseModel
{
    use HasAutoAction;
    use HasEventNotifyConfig;
    use HasFactory;
    use SoftDeletes;

    protected $table = 'bpms_workflow_states';

    protected $guarded = ['id'];

    protected $casts = [
        'position'                => StatePosition::class,
        'delayed_action_type'     => DelayedActionType::class,
        'payload'                 => 'array',
        'failure_reasons'         => 'array',
        'has_success_probability' => 'boolean',
        'is_active'               => 'boolean',
    ];

    public function allowedOwners(): BelongsToMany
    {
        $table = (new StateOrdination())->getTable();

        return $this->belongsToMany(Position::class, $table, 'state_id', 'position_id')
            ->where('ordination_type', '=', StateOrdinationType::AllowedOwners)
        ;
    }

    public function workflow(): BelongsTo
    {
        return $this->belongsTo(Workflow::class, 'workflow_id');
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class, 'state_id');
    }

    public function variables(): HasMany
    {
        return $this->hasMany(WorkflowVariable::class, 'state_id');
    }

    protected static function newFactory(): WorkflowStateFactory
    {
        return WorkflowStateFactory::new();
    }
}
