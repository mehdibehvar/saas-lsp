<?php

namespace App\Core\BPMS\Entities;

use App\Core\BPMS\DTOs\DateRange;
use App\Core\BPMS\DTOs\FollowupDTO;
use App\Core\BPMS\DTOs\TaskDTO;
use App\Core\BPMS\Enums\StatePosition;
use App\Core\BPMS\Enums\SuccessProbability;
use App\Core\BPMS\Enums\TaskPriority;
use App\Core\User\Entities\User;
use App\Modules\SalesFlow\Cart\Entities\Coupon;
use App\Modules\SalesFlow\Payment\Entities\Payment;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use InvalidArgumentException;

/**
 * @property-read integer $id
 *
 * @property integer $created_by
 * @property integer $owner_id
 * @property integer $workflow_id
 * @property integer $state_id
 * @property integer $user_id
 * @property integer $failure_reason_id
 *
 * @property string $mobile
 * @property string $email
 * @property string $full_name
 * @property string $description
 *
 * @property-read string $entity_title
 * @property string $entity_type
 * @property integer $entity_id
 *
 * @property StatePosition $current_state_position
 * @property TaskPriority $priority
 * @property boolean $current_success_probability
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
 * @property-read ?User $owner
 * @property-read ?User $creator
 * @property-read ?User $user
 * @property-read Workflow $workflow
 * @property-read ?WorkflowState $state
 * @property-read ?BaseModel $entity
 * @property-read ?FailureReason $failureReason
 * @property-read ?Payment $payment
 * @property-read Collection<Followup> $followups
 *
 * Accessor
 * @property-read string $username
 *
 * @method static Builder relatedTask(?int $userId, ?string $mobile, ?string $email)
 */
class Task extends BaseModel
{
    use SoftDeletes;
    use HasFactory;

    protected $table = 'bpms_tasks';

    protected $guarded = ['id'];

    protected $casts = [
        'current_state_position' => StatePosition::class,
        'priority' => TaskPriority::class,
        'current_success_probability' => SuccessProbability::class,
        'variable_values' => 'array',
        'payload' => 'array',
    ];

    protected $dates = [
        'paid_at',
        'last_followup_date',
        'next_followup_date',
        'must_done_at',
        'finalized_at',
    ];

    public array $protectedFields = [
        'mobile',
        'email',
        'full_name',
    ];

    /**
     * @param Workflow $workflow
     * @param TaskDTO $taskData
     * @return Task
     */
    public function prepareTask(Workflow $workflow, TaskDTO $taskData): Task
    {
        $state = null;
        if (!is_null($taskData->getState())) {
            /** @var null|WorkflowState $state */
            $state = WorkflowState::query()->find($taskData->getState());
        }

        $changedVariables = $taskData->getVariableValues();
        /*
         * We need values that are not sent in the request not to be removed
         *
         * Otherwise, the items that have not changed will not be found
         * We need to put the changed variables in the second parameter
         */
        $variablesThatHaveNotChanged = !empty($this->variable_values) ? array_diff($this->variable_values, $changedVariables) : [];

        $this->workflow_id = $workflow->id;
        $this->created_by = $taskData->getCreatorId();
        $this->entity_type = $taskData->getEntityType();
        $this->entity_id = $taskData->getEntityType() ? $taskData->getEntityId() : null;
        $this->owner_id = $taskData->getOwner();
        $this->state_id = $state->id ?? $workflow->defaultState()?->id;
        $this->current_state_position = $state->position ?? StatePosition::Start;
        $this->user_id = $taskData->getUserId();
        $this->full_name = $taskData->getFullName();
        $this->mobile = $taskData->getMobile();
        $this->email = $taskData->getEmail();
        $this->description = $taskData->getDescription();
        $this->priority = $taskData->getPriority() ?? TaskPriority::Medium;
        /*
         * We need to put the changed variables in the second parameter
         * Otherwise, the previous value of the variable will be stored
         */
        $this->variable_values = array_merge($variablesThatHaveNotChanged, $changedVariables);
        $this->next_followup_date = $taskData->getNextFollowupDate();
        $this->must_done_at = $this->must_done_at ?? now()->addSeconds($workflow->max_duration);
        $this->payload = !empty($taskData->getPayload()) ? $taskData->getPayload() : $this->payload;
        $this->failure_reason_id = $taskData->getFailureReasonId() ?? $this->failure_reason_id;
        $this->payment_id = $taskData->getPaymentId() ?? $this->payment_id;
        $this->paid_at = $taskData->getPaidAt() ?? $this->paid_at;
        $this->income = $taskData->getIncome() ?? $this->income;
        $this->seconds_to_done = $taskData->getSecondsToDone() ?? $this->seconds_to_done;
        $this->current_state_position = $taskData->getCurrentSuccessProbability() ?? $this->current_state_position;
        $this->last_followup_date = $taskData->getLastFollowupDate() ?? $this->last_followup_date;
        $this->finalized_at = $taskData->getFinalizedAt() ?? $this->finalized_at;
        $this->updated_at = $taskData->getUpdatedAt() ?? now();
        $this->created_at = $taskData->getCreatedAt() ?? ($this->created_at ?? now());

        return $this;
    }

    public static function toPersianAttributes(): array
    {
        return [
            'full_name' => 'نام',
            'mobile' => 'موبایل',
            'email' => 'ایمیل',
            'entity_title' => 'محصول',
            'state' => 'وضعیت',
            'owner' => 'مسئول پیگیری',
            'next_followup_date' => 'تاریخ پیگیری بعدی',
            'priority' => 'اولویت',
        ];
    }

    public function prepareFollowup(FollowupDTO $followupData): Followup
    {
        $followup = new Followup();
        $followup->created_by = $followupData->creatorId;
        $followup->task_id = $this->id;
        $followup->current_state_id = $this->state_id;
        $followup->next_state_id = $followupData->stateId ?? $this->state_id;
        $followup->refer_to_id = $followupData->referToId;
        $followup->type = $followupData->type;
        $followup->next_followup_date = $followupData->nextFollowupDate;
        $followup->success_probability = $followupData->successProbability;
        $followup->result = $followupData->result;
        $followup->channel = $followupData->channel;
        $followup->payload = $followupData->payload;

        return $followup;
    }

    public function isDelayed(): bool
    {
        return $this->next_followup_date && $this->next_followup_date < now();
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

    public function customToArray(): array
    {
        return [
            'full_name' => $this->full_name,
            'mobile' => $this->mobile,
            'email' => $this->email,
            'entity_title' => $this->getEntityTitle(),
            'variable_values' => $this->variable_values,
            'payload' => $this->payload,
            'state' => $this->state->name_fa,
            'owner' => $this->owner?->display_name,
            'next_followup_date' => nice_date($this->next_followup_date, 'Y-m-d H:i:s'),
            'priority' => $this->priority->toPersian(),
        ];
    }

    public function getVariableValue(WorkflowVariable $variable): string
    {
        if (empty($this->variable_values[$variable->normalizedName()])) {
            return 'بدون پاسخ';
        }

        if (isset($variable->payload['choices'][$this->variable_values[$variable->normalizedName()]])) {
            return $variable->payload['choices'][$this->variable_values[$variable->normalizedName()]];
        }

        return $this->variable_values[$variable->normalizedName()];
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
        return $this->belongsTo(User::class, 'user_id')->withTrashed();
    }

    public function workflow(): BelongsTo
    {
        return $this->belongsTo(Workflow::class, 'workflow_id');
    }

    public function state(): BelongsTo
    {
        return $this->belongsTo(WorkflowState::class, 'state_id');
    }

    public function failureReason(): BelongsTo
    {
        return $this->belongsTo(FailureReason::class, 'failure_reason_id');
    }

    public function coupons(): MorphMany
    {
        return $this->morphMany(Coupon::class, 'owner');
    }

    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class, 'payment_id');
    }

    public function scopeRelatedTask(Builder $query, ?int $userId, ?string $mobile, ?string $email): Builder
    {
        if (is_null($userId) && is_null($mobile) && is_null($email)) {
            throw new InvalidArgumentException('The parameters are not valid');
        }

        return $query
            ->where(function (Builder $query) use ($userId, $mobile, $email) {
                $query
                    ->when($userId, function (Builder $query) use ($userId) {
                        $query->orWhere('user_id', '=', $userId);
                    })
                    ->when($mobile, function (Builder $query) use ($mobile) {
                        $query->orWhere('mobile', '=', $mobile);
                    })
                    ->when($email, function (Builder $query) use ($email) {
                        $query->orWhere('email', '=', $email);
                    });
            });
    }

    public function scopeOnDateRange(Builder $query, DateRange $dateRange): Builder
    {
        return $query
            ->where(function (Builder $query) use ($dateRange) {
                $query
                    ->where(function (Builder $query) use ($dateRange) {
                        $query->whereNotNull('next_followup_date')
                            ->whereBetween('next_followup_date', $dateRange->toArray());
                    })
                    ->orWhere(function (Builder $query) use ($dateRange) {
                        $query->whereNull('next_followup_date')
                            ->whereBetween('last_followup_date', $dateRange->toArray());
                    });
            });
    }

    public function scopeLessThanDate(Builder $query, Carbon $date)
    {
        return $query
            ->where(function (Builder $query) use ($date) {
                $query
                    ->where(function (Builder $query) use ($date) {
                        $query->whereNotNull('next_followup_date')
                            ->where('next_followup_date', '<', $date);
                    })
                    ->orWhere(function (Builder $query) use ($date) {
                        $query->whereNull('next_followup_date')
                            ->where('last_followup_date', '<', $date);
                    });
            });
    }

    public function scopeMoreThanDate(Builder $query, Carbon $date)
    {
        return $query
            ->where(function (Builder $query) use ($date) {
                $query
                    ->where(function (Builder $query) use ($date) {
                        $query->whereNotNull('next_followup_date')
                            ->where('next_followup_date', '>', $date);
                    })
                    ->orWhere(function (Builder $query) use ($date) {
                        $query->whereNull('next_followup_date')
                            ->where('last_followup_date', '>', $date);
                    });
            });
    }


    protected function description(): Attribute
    {
        return Attribute::make(
            get: fn (?string $value) => null !== $value ? html_anti_xss($value) : $value,
        );
    }
}
