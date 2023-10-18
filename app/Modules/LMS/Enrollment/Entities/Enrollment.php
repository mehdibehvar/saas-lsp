<?php

namespace App\Modules\LMS\Enrollment\Entities;

use App\Core\General\Utilities\PercentageCalculation;
use App\Modules\HLMS\Entities\Course as HlmsCourse;
use App\Modules\LMS\Enrollment\Database\Factories\EnrollmentFactory;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Carbon;
use App\Core\User\Entities\User;
use App\Core\General\Utilities\Lang;
use Illuminate\Database\Eloquent\Model;
use App\Core\General\Utilities\DateTime;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Enums\ProductItemType;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Modules\LMS\Enrollment\Enums\EnrollmentType;
use App\Modules\LMS\Enrollment\Utilities\EnrollmentHashGenerator;
use App\Modules\LMS\Enrollment\Exceptions\Business\EnrollmentApplicationException;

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
 * @property Carbon|null expiration_date
 * @property Carbon|null support_expiration_date
 * @property Carbon|null refunded_at
 *
 * relations
 * @property-read Product product
 * @property-read Cart|null cart
 * @property-read User user
 * @property-read User $creator
 *
 * accessor
 * @property-read int remained_amount
 */
class Enrollment extends Model
{
    use HasFactory;

    public $table = 'lms_enrollments';

    protected $guarded = ['id'];

    protected $attributes = [
        'access_percent' => 0,
        'is_active' => true,
        'expiration_date' => null
    ];

    protected $dates = [
        'expiration_date',
        'support_expire_date',
        'refunded_at',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'payload' => 'array',
        'type' => EnrollmentType::class,
    ];

    /**
     * In month
     */
    private const GIFT_SUBSCRIPTION_PERIOD = 1;

    protected static function newFactory()
    {
        return EnrollmentFactory::new();
    }

    protected static function boot()
    {
        parent::boot();
        static::saving(function ($model) {
            if ($model->isDirty()) {
                $model->last_log_date = Carbon::now();
            }
        });
    }

    public static function direct(Product|ProductItem|HlmsCourse $entity, User $user, EnrollmentType $enrollmentType, int $payAmount = 0, $forceFree = false, $created_at = null, ?int $cartId = null): Enrollment
    {
        if (self::haveAlreadyEnrolled($entity, $user)) {
            throw EnrollmentApplicationException::alreadyEnrolled();
        }

        /*if ($product->isNotFree() && !$forceFree) {
            throw EnrollmentApplicationException::productIsNotFree();
        }*/

        $enrollment = new self();
        $enrollment->type = $enrollmentType;
        $enrollment->pay_amount = $payAmount;
        $enrollment->user()->associate($user);
        $enrollment->entity_type = $entity->getMorphClass();
        $enrollment->entity_id = $entity->id;
        $enrollment->access_percent = 100;
        $enrollment->cart_id = $cartId;
        $enrollment->is_active = true;
        $enrollment->hash = EnrollmentHashGenerator::generate();
        $enrollment->support_expiration_date = Carbon::now()->addYear();
        $enrollment->created_at = $created_at ?? Carbon::now();

        return $enrollment;
    }

    public static function gift(Product $product, User $user, Enrollment $giftedBy): Enrollment
    {
        if (self::haveAlreadyEnrolled($product, $user)) {
            throw EnrollmentApplicationException::alreadyEnrolled();
        }

        $enrollment = new self;
        $enrollment->pay_amount = $product->price;
        $enrollment->user()->associate($user);
        $enrollment->entity_type = 'lms_products';
        $enrollment->entity_id = $product->id;
        // $enrollment->category_id = $product->category_id;
        // $enrollment->gifted_because_of = $giftedBy->id;
        // $enrollment->gift_source = Product::class;
        $enrollment->payload = json_encode([
            'gift_because_of' => $giftedBy->id,
            'gift_source' => Product::class,
        ]);

        $enrollment->access_percent = 100;
        $enrollment->hash = EnrollmentHashGenerator::generate();
        $enrollment->support_expiration_date = Carbon::now()->addYear();

        return $enrollment;
    }

    public static function haveAlreadyEnrolled(Product|ProductItem|HlmsCourse $entity, User $user): bool
    {
        return Enrollment::notRefunded()->forEntity($entity)->forUser($user)->exists();
    }

    public static function exists(int $userId, int $entityId, $entityType = 'lms_products'): bool
    {
        return self::query()
            ->where('user_id', $userId)
            ->where('entity_type', $entityType)
            ->where('entity_id', $entityId)
            ->whereNull('refunded_at')
            ->count();
    }

    public static function findByUserAndProduct(int $userId, int $productId)
    {
        return Enrollment::query()
            ->where('user_id', $userId)
            ->where('entity_type', 'lms_products')
            ->where('entity_id', $productId)
            ->where('is_active', true)
            ->whereNull('refunded_at')
            ->first();
    }

    public static function findChapterEnrollmentByUserAndProductItem(int $userId, int $productItemId): ?self
    {
        return Enrollment::query()
            ->where('user_id', $userId)
            ->where('entity_type', (new ProductItem())->getMorphClass())
            ->where('entity_id', $productItemId)
            ->where('is_active', true)
            ->whereNull('refunded_at')
            ->first();
    }

    public static function updateMainItemsCount($product)
    {
        $count = $product->items->whereNotIn('type', [ProductItemType::Chapter, ProductItemType::Heading])
            ->whereNotNull('published_at')
            ->count();

        Enrollment::where(['entity_id' => $product->id, 'entity_type' => 'lms_products'])->update(['main_items_count' => $count]);
    }

    /*Functions*/

    public function toggleActive()
    {
        return $this->isActive() ? $this->deactivate() : $this->activate();
    }

    public function recalculateAmounts(): self
    {
        $this->must_paid = intval($this->invoices()->sum('amount'));
        $this->current_paid = intval($this->invoices()->paid()->sum('amount'));
        $this->settled_at = $this->invoices()->paid()->count() === $this->invoices()->count() ? Carbon::now() : null;
        if ($this->isSettled()) {
            $this->access_percent = 100;
        } else {
            $this->access_percent = intval(round($this->invoices()->paid()->count() * 100 / $this->invoices()->count()));
        }
        return $this;
    }

    public function isActive(): bool
    {
        return $this->is_active;
    }

    public function deactivate($description = ''): self
    {
        $payload = $this->getPayloadAsArray();
        $payload['inactivation_description'] = $description;
        $this->payload = json_encode($payload);
        $this->is_active = false;
        return $this;
    }

    private function isGifted(): bool
    {
        return isset($this->payload['gifted_because_of']) ?? false;
    }

    public function activate(): self
    {
        $payload = $this->getPayloadAsArray();
        $this->is_active = true;
        $payload['inactivation_description'] = '';
        $this->payload = json_encode($payload);
        return $this;
    }

    public function refund(Carbon $date): Enrollment
    {
        $this->refunded_at = $date;
        $description = "انصرافی " . $this->isGifted() ? '(هدیه)' : '';
        $this->deactivate($description);
//        $this->causes('enrollment.refunded', $this);
        return $this;
    }

    public function isRefunded(): bool
    {
        return !is_null($this->refunded_at);
    }

    public function isExpired(): bool
    {
        return $this->expiration_date && $this->expiration_date->lte(Carbon::now());
    }

    public function incrementVisitedCount(): self
    {
        $this->visited_count++;
        return $this;
    }

    public function incrementStartedCount(): self
    {
        $this->started_count++;
        return $this;
    }

    public function incrementCompletedCount(): self
    {
        $this->completed_count++;
        return $this;
    }

    private function isSettled(): bool
    {
        return !is_null($this->settled_at);
    }

    public function isOnetime(): bool
    {
        return $this->payment_type instanceof Onetime;
    }

    public function isInstallment(): bool
    {
        return $this->payment_type instanceof Installment;
    }

    public function updateLogCounts()
    {
        // ProductItem::where('item_id')->...
    }

    public function progressPercent()
    {
        $publishedItemsCount = $this->entity->publishedItems->count();
        if ($publishedItemsCount == 0) {
            return 0;
        }

        return $this->completed_count / $this->entity->publishedItems->count();
    }

    public function registerLicence(string $licence): Enrollment
    {
        $this->licence = $licence;
        return $this;
    }

    public function getPayloadAsArray(): array
    {
        if(is_array($this->payload) and empty($this->payload)){
            $payload = '';
        }else{
            $payload = $this->payload;
        }

        return json_decode($payload, true) ?? [];
    }

    /*Accessors*/

    public function setGiftBecauseOfAttribute($value)
    {
        $payload = $this->attributes['payload'] ?? [];

        $payload['gift_because_of'] = $value;

        $this->attributes['payload'] = $payload;
    }

    public function setGiftSourceAttribute($value)
    {
        $payload = $this->attributes['payload'] ?? [];

        $payload['gift_source'] = $value;

        $this->attributes['payload'] = $payload;
    }

    public function getGiftedByProduct()
    {
        $gbo_enrollment = Enrollment::find($this->gifted_because_of);
        if (!$gbo_enrollment)
            return null;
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

    public function getRemainingInvoicesCountAttribute(): int
    {
        return $this->invoices()->count() - $this->invoices()->whereNotNull('paid_at')->count();
    }

    public function getPaidInvoicesCountAttribute(): int
    {
        return $this->invoices()->whereNotNull('paid_at')->count();
    }

    public function getInvoicesCountAttribute(): int
    {
        return $this->invoices()->count();
    }

    public function getIsActiveInPersianAttribute(): string
    {
        return $this->attributes['is_active'] == 1 ? 'فعال' : 'غیر فعال';
    }

    public function getPayAmountInPersianAttribute(): string
    {
        return Lang::toPersianPrice($this->attributes['pay_amount']);
    }

    public function getCreatedAtInPersianAttribute(): string
    {
        return DateTime::toJalaliWithPersianNumber($this->attributes['created_at']);
    }

    public function getSupportExpirationDateInPersianAttribute(): string
    {
        return is_null($this->attributes['support_expiration_date']) ? '' : DateTime::toJalaliWithPersianNumber($this->attributes['support_expiration_date']);
    }

    public function getExpirationDateInPersianAttribute(): string
    {
        return is_null($this->attributes['expiration_date']) ? '' : DateTime::toJalaliWithPersianNumber($this->attributes['expiration_date']);
    }

    public function getInactivationDescriptionAttribute(): string
    {
        return $this->payload['inactivation_description'] ?? '';
    }

    public function getProgressPercentInPersianAttribute()
    {
        return Lang::toPersian(($this->attributes['progress_percent'] ?? 0));
    }

    /*Relations*/

    public function scopeForUser($query, User $user)
    {
        return $query->where('user_id', $user->getKey());
    }

    public function scopeForEntity($query, Product|ProductItem|HlmsCourse $entity)
    {
        return $query->where('entity_id', $entity->getKey())->where('entity_type', $entity->getMorphClass());
    }

    public function scopeNotRefunded($query)
    {
        return $query->whereNull('refunded_at');
    }

    public function gifts(): HasMany
    {
        return $this->hasMany(Enrollment::class, 'gifted_because_of');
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

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    public function enrollmentLogs(): HasMany
    {
        return $this->hasMany(EnrollmentLog::class);
    }
}
