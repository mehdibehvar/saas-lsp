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
use App\Core\BPMS\Database\Factories\TaskFactory;
use App\Core\BPMS\DTOs\DateRange;
use App\Core\BPMS\Entities\Casts\TaskPayload;
use App\Core\BPMS\Entities\ValueObjects\TaskPayloadObject;
use App\Core\BPMS\Enums\StatePosition;
use App\Core\BPMS\Enums\SuccessProbability;
use App\Core\BPMS\Enums\TaskPriority;
use App\Core\Media\Services\Contracts\HasCoreMedia;
use App\Core\Media\Services\Contracts\MediaService;
use App\Core\Media\Traits\InteractsWithCoreMedia;
use App\Core\User\Entities\User;
use App\Models\BaseModel;
use App\Modules\SalesFlow\Cart\Entities\Coupon;
use App\Modules\SalesFlow\Payment\Entities\Payment;
use App\Modules\Shop\Entities\Product;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

/**
 * @property int    $id
 * @property int    $created_by
 * @property int    $owner_id
 * @property int    $workflow_id
 * @property int    $state_id
 * @property int    $user_id
 * @property int    $failure_reason_id
 * @property int    $source_id
 * @property string $mobile
 * @property string $email
 * @property string $full_name
 * @property string $entity_type
 * @property int    $entity_id
 * @property int    $payment_id
 * @property int    $income
 * @property int    $seconds_to_done
 * @property int    $followup_count
 *
 * Casts
 * @property StatePosition      $current_state_position
 * @property TaskPriority       $priority
 * @property SuccessProbability $current_success_probability
 * @property TaskPayloadObject  $payload
 * @property bool               $under_review
 * @property bool               $pinned
 * @property array              $variable_values
 *
 * Dates
 * @property Carbon $paid_at
 * @property Carbon $last_followup_date
 * @property Carbon $next_followup_date
 * @property Carbon $must_done_at
 * @property Carbon $finalized_at
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property Carbon $deleted_at
 *
 * Relations
 * @property ?User                    $owner
 * @property ?User                    $creator
 * @property ?User                    $user
 * @property Workflow                 $workflow
 * @property ?WorkflowState           $state
 * @property ?BaseModel               $entity
 * @property ?FailureReason           $failureReason
 * @property ?Payment                 $payment
 * @property Collection<Followup>     $followups
 * @property ?Source                  $source
 * @property Collection<SourceEntity> $sourceEntities
 *
 * Accessor
 * @property string $username
 * @property string $description
 * @property string $entity_title
 * @property string $entity_price
 *
 * @method static Builder relatedTask(?int $userId, ?string $mobile, ?string $email)
 */
class Task extends BaseModel implements HasCoreMedia
{
    use HasAttachment;
    use HasFactory;
    use InteractsWithCoreMedia;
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
        'payload'                     => TaskPayload::class,
        'under_review'                => 'boolean',
        'pinned'                      => 'boolean',
    ];

    protected $dates = [
        'paid_at',
        'last_followup_date',
        'next_followup_date',
        'must_done_at',
        'finalized_at',
    ];

    // TODO: refactor getVariableValue method and remove it from task model.
    public function getVariableValue(WorkflowVariable $variable): string
    {
        $value = $this->variable_values[$variable->normalizedName()] ?? null;
        if (null === $value) {
            return 'بدون پاسخ';
        }

        if (isset($variable->payload['choices'][$value])) {
            return $variable->payload['choices'][$value];
        }

        if (Str::isUuid($value)) {
            try {
                $mediaService = resolve(MediaService::class);
                $media = $mediaService->show($value);

                return '<a download="download" href="' . $media->getUrl() . '">دانلود فایل</a>';
            } catch (ModelNotFoundException $exception) {
                return 'بدون پاسخ';
            }
        }

        return $value;
    }

    public function getOwnerId(): ?int
    {
        return $this->owner_id;
    }

    public function getOwnerId(): ?int
    {
        return $this->owner_id;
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

    public function source(): BelongsTo
    {
        return $this->belongsTo(Source::class, 'source_id');
    }

    public function sourceEntities(): HasMany
    {
        return $this->hasMany(SourceEntity::class, 'task_id');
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
            get: fn (): string => $this->full_name ?? ($this->user?->full_name ?? 'کاربر'),
        );
    }

    protected function description(): Attribute
    {
        return Attribute::make(
            get: static fn ($value) => html_anti_xss($value),
            set: static fn ($value) => html_anti_xss($value),
        );
    }

    protected function entityTitle(): Attribute
    {
        return new Attribute(
            get: function () {
                $entity = $this->entity;
                if (null === $entity) {
                    return 'نامشخص';
                }

                return $entity->title_short ?? ($entity->title ?? (
                    $entity->name_fa ?? ($entity->title_fa ?? 'نامشخص')
                ));
            },
        );
    }

    protected function isDelayed(): Attribute
    {
        return new Attribute(
            get: function () {
                return $this->next_followup_date && $this->next_followup_date < now();
            },
        );
    }

    protected function entityPrice(): Attribute
    {
        return new Attribute(
            get: function () {
                if (null === $this->entity) {
                    return null;
                }

                if ($this->entity_type === (new Product())->getTable()) {
                    return $this->entity->variants()->min('price_percent');
                }

                return $this->entity->price;
            },
        );
    }

    protected static function newFactory(): TaskFactory
    {
        return TaskFactory::new();
    }
}
