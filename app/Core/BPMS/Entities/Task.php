<?php

namespace App\Core\BPMS\Entities;

use App\Core\BPMS\Enums\StatePosition;
use App\Core\BPMS\Enums\SuccessProbability;
use App\Core\BPMS\Enums\TaskPriority;
use App\Core\User\Entities\User;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * @property-read integer $id
 *
 * @property integer $created_by
 * @property integer $owner_id
 * @property integer $workflow_id
 * @property integer $state_id
 * @property integer $user_id
 *
 * @property string $mobile
 * @property string $email
 * @property string $full_name
 * @property string $description
 *
 * @property string $entity_type
 * @property integer $entity_id
 *
 * @property StatePosition $current_state_position
 * @property TaskPriority $priority
 * @property boolean $current_success_probability
 * @property array $failure_reasons
 * @property array $variable_values
 * @property array $payload
 *
 * @property integer $payment_id
 * @property integer $income
 * @property integer $seconds_to_done
 * @property integer $followup_count
 *
 * @property Carbon $paid_at
 * @property Carbon $last_followup_date
 * @property Carbon $next_followup_date
 * @property Carbon $must_done_at
 * @property Carbon $finalized_at
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property Carbon $deleted_at
 *
 * @property-read User $owner
 * @property-read User $creator
 * @property-read User $user
 * @property-read Workflow $workflow
 * @property-read WorkflowState $state
 * @property-read Model $entity
 */
class Task extends Model
{
    use SoftDeletes, HasFactory;

    protected $table = 'bpms_tasks';

    protected $guarded = ['id'];

    protected $casts = [
        'current_state_position' => StatePosition::class,
        'priority' => TaskPriority::class,
        'current_success_probability' => SuccessProbability::class,
        'failure_reasons' => 'array',
        'variable_values' => 'array',
        'payload' => 'array',
    ];

    protected $dates = [
        'paid_at', 'last_followup_date', 'next_followup_date',
        'must_done_at', 'finalized_at',
    ];

    /**
     * @param Workflow $workflow
     * @param array $data
     * @param User|null $creator
     * @return Task
     */
    public function setData(
        Workflow       $workflow,
        array          $data,
        ?User          $creator = null
    ): Task
    {
        $user = User::findByMobile($data['mobile']);
        if (!$user && isset($data['email'])) {
            $user = User::findByEmail($data['email']);
        }
        $state = null;
        if (isset($data['state'])) {
            /* @var ?WorkflowState $state */
            $state = WorkflowState::query()->find($data['state']);
        }

        $this->workflow_id = $workflow->id;
        $this->created_by = $creator?->id;
        $this->entity_type = $data['entity_type'] ?? null;
        $this->entity_id = $data['entity_id'] ?? null;
        $this->owner_id = $data['owner'] ?? $creator?->id;
        $this->state_id = $state->id ?? $workflow->defaultState()?->id;
        $this->current_state_position = $state->position ?? StatePosition::Start;
        $this->user_id = $user?->id;
        $this->full_name = $data['full_name'];
        $this->mobile = $data['mobile'];
        $this->email = $data['email'] ?? null;
        $this->description = $data['description'] ?? '';
        $this->priority = $data['priority'] ?? TaskPriority::Medium;
        $this->variable_values = $data['variable_values'] ?? null;
        $this->next_followup_date = $data['next_followup_date'];
        $this->must_done_at = now()->addSeconds($workflow->max_duration);

        return $this;
    }

    public function getUsernameAttribute()
    {
        return $this->full_name ?? ($this?->user->display_name ?? $this?->user->real_name);
    }

    public function getEntityTitle()
    {
        if (!$this->entity) {
            return 'نامشخص';
        }

        return $this->entity->title ?? ($this->entity->name_fa ?? ($this->entity->title_fa ?? 'نامشخص'));
    }

    public function entity(): MorphTo
    {
        return $this->morphTo('entity');
    }

    public function followups(): HasMany
    {
        return $this->hasMany(Followup::class, 'task_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function workflow(): BelongsTo
    {
        return $this->belongsTo(Workflow::class, 'workflow_id');
    }

    public function state(): BelongsTo
    {
        return $this->belongsTo(WorkflowState::class, 'state_id');
    }
}
