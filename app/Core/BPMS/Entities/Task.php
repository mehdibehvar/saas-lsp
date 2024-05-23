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

use App\Core\BPMS\DTOs\DateRange;
use App\Core\BPMS\DTOs\FollowupDTO;
use App\Core\BPMS\DTOs\TaskDTO;
use App\Core\BPMS\Enums\StatePosition;
use App\Core\BPMS\Enums\SuccessProbability;
use App\Core\BPMS\Enums\TaskPriority;
use App\Core\User\Entities\User;
use App\Models\BaseModel;
use App\Modules\SalesFlow\Cart\Entities\Coupon;
use App\Modules\SalesFlow\Payment\Entities\Payment;
use Carbon\Carbon;
use Database\Factories\TaskFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int                  $id
 * @property int                  $created_by
 * @property int                  $owner_id
 * @property int                  $workflow_id
 * @property int                  $state_id
 * @property int                  $user_id
 * @property int                  $failure_reason_id
 * @property string               $mobile
 * @property string               $email
 * @property string               $full_name
 * @property string               $description
 * @property string               $entity_title
 * @property string               $entity_type
 * @property int                  $entity_id
 * @property StatePosition        $current_state_position
 * @property TaskPriority         $priority
 * @property SuccessProbability   $current_success_probability
 * @property bool                 $under_review
 * @property array                $variable_values
 * @property array                $payload
 * @property int                  $payment_id
 * @property int                  $income
 * @property int                  $seconds_to_done
 * @property int                  $followup_count
 * @property Carbon               $paid_at
 * @property Carbon               $last_followup_date
 * @property Carbon               $next_followup_date
 * @property Carbon               $must_done_at
 * @property Carbon               $finalized_at
 * @property Carbon               $created_at
 * @property Carbon               $updated_at
 * @property Carbon               $deleted_at
 * @property ?User                $owner
 * @property ?User                $creator
 * @property ?User                $user
 * @property Workflow             $workflow
 * @property ?WorkflowState       $state
 * @property ?BaseModel           $entity
 * @property ?FailureReason       $failureReason
 * @property ?Payment             $payment
 * @property Collection<Followup> $followups
 *
 * Accessor
 * @property string $username
 *
 * @method static Builder relatedTask(?int $userId, ?string $mobile, ?string $email)
 */
class Task extends BaseModel
{
    use HasFactory;
    use SoftDeletes;

    public array $protectedFields = [
        'mobile',
        'email',
        'full_name',
    ];

    protected $table = 'bpms_tasks';

    protected $guarded = ['id'];

    protected $casts = [
        'current_state_position'      => StatePosition::class,
        'priority'                    => TaskPriority::class,
        'current_success_probability' => SuccessProbability::class,
        'variable_values'             => 'array',
        'payload'                     => 'array',
        'under_review'                => 'boolean',
    ];

    protected $dates = [
        'paid_at',
        'last_followup_date',
        'next_followup_date',
        'must_done_at',
        'finalized_at',
    ];

    public function prepareTask(Workflow $workflow, TaskDTO $taskData): self
    {
        $state = null;
        if (null !== $taskData->state) {
            /** @var null|WorkflowState $state */
            $state = WorkflowState::query()->find($taskData->state);
        }

        $changedVariables = $taskData->variableValues ?? [];
        /*
         * We need values that are not sent in the request not to be removed
         *
         * Otherwise, the items that have not changed will not be found
         * We need to put the changed variables in the second parameter
         */
        $variablesThatHaveNotChanged = !empty($this->variable_values) ? array_diff($this->variable_values, $changedVariables) : [];

        $this->workflow_id            = $workflow->id;
        $this->created_by             = $taskData->creatorId;
        $this->entity_type            = $taskData->entityType;
        $this->entity_id              = $taskData->entityType ? $taskData->entityId : null;
        $this->owner_id               = $taskData->owner;
        $this->state_id               = $state->id                     ?? $workflow->defaultState()?->id;
        $this->current_state_position = $state->position ?? StatePosition::Start;
        $this->user_id                = $taskData->userId;
        $this->full_name              = $taskData->fullName;
        $this->mobile                 = $taskData->mobile;
        $this->email                  = $taskData->email;
        $this->description            = $taskData->description;
        $this->priority               = $taskData->priority ?? TaskPriority::Medium;
        /*
         * We need to put the changed variables in the second parameter
         * Otherwise, the previous value of the variable will be stored
         */
        $this->variable_values = array_merge($variablesThatHaveNotChanged, $changedVariables);
        $this->next_followup_date = $taskData->nextFollowupDate;
        $this->must_done_at = $this->must_done_at ?? now()->addSeconds($workflow->max_duration);
        $this->payload = !empty($taskData->payload) ? $taskData->payload : $this->payload;
        $this->failure_reason_id = $taskData->failureReasonId ?? $this->failure_reason_id;
        $this->payment_id = $taskData->paymentId ?? $this->payment_id;
        $this->paid_at = $taskData->paidAt ?? $this->paid_at;
        $this->income = $taskData->income ?? $this->income;
        $this->seconds_to_done = $taskData->secondsToDone ?? $this->seconds_to_done;
        $this->current_state_position = $taskData->currentSuccessProbability ?? $this->current_state_position;
        $this->last_followup_date = $taskData->lastFollowupDate ?? $this->last_followup_date;
        $this->finalized_at = $taskData->finalizedAt ?? $this->finalized_at;
        $this->updated_at = $taskData->updatedAt ?? now();
        $this->created_at = $taskData->createdAt ?? ($this->created_at ?? now());

        return $this;
    }

    public function prepareFollowup(FollowupDTO $followupData): Followup
    {
        $followup                      = new Followup();
        $followup->created_by          = $followupData->creatorId;
        $followup->task_id             = $this->id;
        $followup->current_state_id    = $this->state_id;
        $followup->next_state_id       = $followupData->stateId ?? $this->state_id;
        $followup->refer_to_id         = $followupData->referToId;
        $followup->type                = $followupData->type;
        $followup->next_followup_date  = $followupData->nextFollowupDate;
        $followup->success_probability = $followupData->successProbability;
        $followup->result              = $followupData->result;
        $followup->channel             = $followupData->channel;
        $followup->payload             = $followupData->payload;

        return $followup;
    }

    public function isDelayed(): bool
    {
        return $this->next_followup_date && $this->next_followup_date < now();
    }

    public function entityTitle(): Attribute
    {
        return new Attribute(
            get: function () {
                if (null === $this->entity) {
                    return 'نامشخص';
                }

                return $this->entity->title ?? ($this->entity->name_fa ?? ($this->entity->title_fa ?? 'نامشخص'));
            },
        );
    }

    public function customToArray(): array
    {
        return [
            'full_name'          => $this->full_name,
            'mobile'             => $this->mobile,
            'email'              => $this->email,
            'entity_title'       => $this->entity_title,
            'variable_values'    => $this->variable_values,
            'payload'            => $this->payload,
            'state'              => $this->state->name_fa,
            'owner'              => $this->owner?->display_name,
            'next_followup_date' => nice_date($this->next_followup_date, 'Y-m-d H:i:s'),
            'priority'           => $this->priority->toPersian(),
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
        if (null === $userId && null === $mobile && null === $email) {
            throw new \InvalidArgumentException('The parameters are not valid');
        }

        return $query
            ->where(static function (Builder $query) use ($userId, $mobile, $email): void {
                $query
                    ->when($userId, static function (Builder $query) use ($userId): void {
                        $query->orWhere('user_id', '=', $userId);
                    })
                    ->when($mobile, static function (Builder $query) use ($mobile): void {
                        $query->orWhere('mobile', '=', $mobile);
                    })
                    ->when($email, static function (Builder $query) use ($email): void {
                        $query->orWhere('email', '=', $email);
                    })
                ;
            })
        ;
    }

    public function scopeOnDateRange(Builder $query, DateRange $dateRange): Builder
    {
        return $query
            ->where(static function (Builder $query) use ($dateRange): void {
                $query
                    ->where(static function (Builder $query) use ($dateRange): void {
                        $query->whereNotNull('next_followup_date')
                            ->whereBetween('next_followup_date', $dateRange->toArray())
                        ;
                    })
                    ->orWhere(static function (Builder $query) use ($dateRange): void {
                        $query->whereNull('next_followup_date')
                            ->whereBetween('last_followup_date', $dateRange->toArray())
                        ;
                    })
                ;
            })
        ;
    }

    public function scopeLessThanDate(Builder $query, Carbon $date)
    {
        return $query
            ->where(static function (Builder $query) use ($date): void {
                $query
                    ->where(static function (Builder $query) use ($date): void {
                        $query->whereNotNull('next_followup_date')
                            ->where('next_followup_date', '<', $date)
                        ;
                    })
                    ->orWhere(static function (Builder $query) use ($date): void {
                        $query->whereNull('next_followup_date')
                            ->where('last_followup_date', '<', $date)
                        ;
                    })
                ;
            })
        ;
    }

    public function scopeMoreThanDate(Builder $query, Carbon $date)
    {
        return $query
            ->where(static function (Builder $query) use ($date): void {
                $query
                    ->where(static function (Builder $query) use ($date): void {
                        $query->whereNotNull('next_followup_date')
                            ->where('next_followup_date', '>', $date)
                        ;
                    })
                    ->orWhere(static function (Builder $query) use ($date): void {
                        $query->whereNull('next_followup_date')
                            ->where('last_followup_date', '>', $date)
                        ;
                    })
                ;
            })
        ;
    }

    protected function username(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->full_name ?? ($this->user?->full_name ?? ''),
        );
    }

    protected function description(): Attribute
    {
        return Attribute::make(
            get: static fn (?string $value) => null !== $value ? html_anti_xss($value) : $value,
        );
    }

    protected static function newFactory(): TaskFactory
    {
        return TaskFactory::new();
    }
}
