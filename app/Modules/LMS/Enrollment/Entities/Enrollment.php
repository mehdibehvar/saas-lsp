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

namespace App\Modules\LMS\Enrollment\Entities;

use App\Core\General\Utilities\DateTime;
use App\Core\General\Utilities\Lang;
use App\Core\User\Entities\User;
use App\Models\BaseModel;
use App\Modules\HLMS\Entities\Course as HlmsCourse;
use App\Modules\LMS\Enrollment\Database\Factories\EnrollmentFactory;
use App\Modules\LMS\Enrollment\Enums\EnrollmentType;
use App\Modules\LMS\Enrollment\Exceptions\Business\EnrollmentApplicationException;
use App\Modules\LMS\Enrollment\Utilities\EnrollmentHashGenerator;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Enums\ProductItemType;
use App\Modules\Marketing\Campaign\Entities\Campaign;
use App\Modules\Marketing\UtmLog\Entities\UtmLog;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Carbon;

/**
 * @property int id
 * @property string hash
 * @property EnrollmentType type
 * @property int user_id
 * @property int $created_by
 * @property string entity_type
 * @property int entity_id
 * @property int organization_id
 * @property string description
 * @property int pay_amount
 * @property int cart_id
 * @property int access_percent
 * @property int progress_percent
 * @property array payload
 * @property bool is_active
 * @property null|Carbon expiration_date
 * @property null|Carbon support_expiration_date
 * @property null|Carbon refunded_at
 *
 * relations
 * @property Product product
 * @property null|Cart cart
 * @property User user
 * @property User $creator
 *
 * accessor
 * @property int remained_amount
 */
class Enrollment extends BaseModel
{
    use HasFactory;

    /**
     * In month.
     */
    private const GIFT_SUBSCRIPTION_PERIOD = 1;

    public $table = 'lms_enrollments';

    protected $guarded = ['id'];

    protected $attributes = [
        'access_percent'  => 0,
        'is_active'       => true,
        'expiration_date' => null,
    ];

    protected $dates = [
        'expiration_date',
        'support_expire_date',
        'refunded_at',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'payload'   => 'array',
        'type'      => EnrollmentType::class,
    ];

    public static function gift(Product $product, User $user, self $giftedBy): self
    {
        if (self::haveAlreadyEnrolled($product, $user)) {
            throw EnrollmentApplicationException::alreadyEnrolled();
        }

        $enrollment             = new self();
        $enrollment->type       = EnrollmentType::Product;
        $enrollment->pay_amount = 0;
        $enrollment->user()->associate($user);
        $enrollment->entity_type = 'lms_products';
        $enrollment->entity_id   = $product->id;
        $enrollment->payload     = [
            'gift_because_of' => $giftedBy->id,
            'gift_source'     => $product->getMorphClass(),
        ];
        $enrollment->access_percent          = 100;
        $enrollment->hash                    = EnrollmentHashGenerator::generate();
        $enrollment->support_expiration_date = Carbon::now()->addYear();

        return $enrollment;
    }

    public static function haveAlreadyEnrolled(HlmsCourse|Product|ProductItem $entity, User $user): bool
    {
        return self::query()
            ->whereNull('refunded_at')
            ->where('user_id', $user->getKey())
            ->where('entity_id', $entity->getKey())
            ->where('entity_type', $entity->getMorphClass())
            ->exists();
    }

    public static function exists(int $userId, int $entityId, $entityType = 'lms_products'): bool
    {
        return (bool) self::query()
            ->where('user_id', $userId)
            ->where('entity_type', $entityType)
            ->where('entity_id', $entityId)
            ->whereNull('refunded_at')
            ->count()
        ;
    }

    public static function findByUserAndProduct(int $userId, int $productId)
    {
        return self::query()
            ->where('user_id', $userId)
            ->where('entity_type', 'lms_products')
            ->where('entity_id', $productId)
            ->where('is_active', true)
            ->whereNull('refunded_at')
            ->first()
        ;
    }

    public static function updateMainItemsCount($product): void
    {
        $count = $product->items->whereNotIn('type', [ProductItemType::Chapter, ProductItemType::Heading])
            ->whereNotNull('published_at')
            ->count()
        ;

        self::where([
            'entity_id'   => $product->id,
            'entity_type' => 'lms_products',
        ])->update([
            'main_items_count' => $count,
        ]);
    }

    // Functions

    public function toggleActive()
    {
        return $this->isActive() ? $this->deactivate() : $this->activate();
    }

    public function isActive(): bool
    {
        return $this->is_active;
    }

    public function deactivate($description = ''): self
    {
        $payload                             = $this->getPayloadAsArray();
        $payload['inactivation_description'] = $description;
        $this->payload                       = json_encode($payload);
        $this->is_active                     = false;

        return $this;
    }

    public function activate(): self
    {
        $payload                             = $this->getPayloadAsArray();
        $this->is_active                     = true;
        $payload['inactivation_description'] = '';
        $this->payload                       = json_encode($payload);

        return $this;
    }

    public function refund(Carbon $date): self
    {
        $this->refunded_at = $date;
        $description       = 'انصرافی ' . $this->isGifted() ? '(هدیه)' : '';
        $this->deactivate($description);

        //        $this->causes('enrollment.refunded', $this);
        return $this;
    }

    public function isRefunded(): bool
    {
        return null !== $this->refunded_at;
    }

    public function isExpired(): bool
    {
        return $this->expiration_date && $this->expiration_date->lte(Carbon::now());
    }

    public function incrementVisitedCount(): self
    {
        ++$this->visited_count;

        return $this;
    }

    public function incrementStartedCount(): self
    {
        ++$this->started_count;

        return $this;
    }

    public function incrementCompletedCount(): self
    {
        ++$this->completed_count;

        return $this;
    }

    public function isOnetime(): bool
    {
        return $this->payment_type instanceof Onetime;
    }

    public function isInstallment(): bool
    {
        return $this->payment_type instanceof Installment;
    }

    public function updateLogCounts(): void
    {
        // ProductItem::where('item_id')->...
    }

    public function progressPercent()
    {
        $publishedItemsCount = $this->entity->publishedItems->count();
        if (0 === $publishedItemsCount) {
            return 0;
        }

        return $this->completed_count / $this->entity->publishedItems->count();
    }

    public function registerLicence(string $licence): self
    {
        $this->licence = $licence;

        return $this;
    }

    public function getPayloadAsArray(): array
    {
        if (\is_array($this->payload) && empty($this->payload)) {
            $payload = '';
        } else {
            $payload = $this->payload;
        }

        return json_decode($payload, true) ?? [];
    }

    // Accessors

    public function setGiftBecauseOfAttribute($value): void
    {
        $payload = $this->attributes['payload'] ?? [];

        $payload['gift_because_of'] = $value;

        $this->attributes['payload'] = $payload;
    }

    public function setGiftSourceAttribute($value): void
    {
        $payload = $this->attributes['payload'] ?? [];

        $payload['gift_source'] = $value;

        $this->attributes['payload'] = $payload;
    }

    public function getGiftedByProduct()
    {
        $gbo_enrollment = self::find($this->gifted_because_of);
        if (!$gbo_enrollment) {
            return null;
        }

        return $gbo_enrollment->entity;
    }

    public function getRemainedAmountAttribute(): int
    {
        return $this->must_paid - $this->current_paid;
    }

    public function getPublishedItemsCountAttribute(): int
    {
        return $this->entity->items()->where('type', ProductItemType::Video)->whereNotNull('published_at')->count();
    }

    public function getIsActiveInPersianAttribute(): string
    {
        return 1 === $this->attributes['is_active'] ? 'فعال' : 'غیر فعال';
    }

    public function getPayAmountInPersianAttribute(): string
    {
        return null !== $this->attributes['pay_amount']
            ? Lang::toPersianPrice($this->attributes['pay_amount'])
            : '۰';
    }

    public function getCreatedAtInPersianAttribute(): string
    {
        return DateTime::toJalaliWithPersianNumber($this->attributes['created_at']);
    }

    public function getSupportExpirationDateInPersianAttribute(): string
    {
        return null === $this->attributes['support_expiration_date'] ? '' : DateTime::toJalaliWithPersianNumber($this->attributes['support_expiration_date']);
    }

    public function getExpirationDateInPersianAttribute(): string
    {
        return null === $this->attributes['expiration_date'] ? '' : DateTime::toJalaliWithPersianNumber($this->attributes['expiration_date']);
    }

    public function getInactivationDescriptionAttribute(): string
    {
        return $this->payload['inactivation_description'] ?? '';
    }

    public function getProgressPercentInPersianAttribute()
    {
        return Lang::toPersian($this->attributes['progress_percent'] ?? 0);
    }

    // Relations

    public function gifts(): HasMany
    {
        return $this->hasMany(self::class, 'gifted_because_of');
    }

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class, 'campaign_id');
    }

    public function utmLog()
    {
        return $this->hasOne(UtmLog::class, 'entity_id')->where('entity', 'enrollment');
    }

    public function cart(): BelongsTo
    {
        return $this->belongsTo(Cart::class, 'cart_id');
    }

    public function entity(): MorphTo
    {
        return $this->morphTo('entity', 'entity_type', 'entity_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function affiliateAgent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'aff_id');
    }

    public function enrollmentLogs(): HasMany
    {
        return $this->hasMany(EnrollmentLog::class);
    }

    public function completedEnrollmentLogs(): HasMany
    {
        return $this->enrollmentLogs()->whereNotNull('completed_at');
    }

    protected static function newFactory()
    {
        return EnrollmentFactory::new();
    }

    protected static function boot(): void
    {
        parent::boot();
        static::saving(static function ($model): void {
            if ($model->isDirty()) {
                $model->last_log_date = Carbon::now();
            }
        });
    }

    private function isGifted(): bool
    {
        return isset($this->payload['gifted_because_of']) ?? false;
    }

    private function isSettled(): bool
    {
        return null !== $this->settled_at;
    }
}
