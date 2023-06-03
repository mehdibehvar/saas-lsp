<?php

namespace App\Modules\LMS\Enrollment\Entities;

use App\Core\General\Utilities\PercentageCalculation;
use App\Modules\LMS\Enrollment\Database\Factories\EnrollmentFactory;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use Illuminate\Database\Eloquent\Factories\HasFactory;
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
 * @property-read int id
 * @property-read string hash
 * @property-read EnrollmentType type
 * @property-read int user_id
 * @property-read string entity_type
 * @property-read int entity_id
 * @property-read int organization_id
 * @property string description
 * @property-read int pay_amount
 * @property-read int cart_id
 * @property-read int access_percent
 * @property-read int progress_percent
 * @property-read array payload
 * @property-read bool is_active
 * @property-read Carbon|null expiration_date
 * @property-read Carbon|null support_expiration_date
 * @property-read Carbon|null refunded_at
 *
 * relations
 * @property-read Product product
 * @property-read Cart|null cart
 * @property-read User user
 *
 * accessor
 * @property-read int remained_amount
 */
class Enrollment extends Model
{
    use HasFactory;

    public $table = 'lms_enrollments';

    protected $guarded = [];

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

    public static function direct(Product|ProductItem $entity, User $user, EnrollmentType $enrollmentType, int $payAmount = 0, $forceFree = false): Enrollment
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
        $enrollment->entity_type = get_class($entity);
        $enrollment->entity_id = $entity->id;
        $enrollment->access_percent = 100;
        $enrollment->is_active = true;
        $enrollment->hash = EnrollmentHashGenerator::generate();
        $enrollment->support_expiration_date = Carbon::now()->addYear();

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
        $enrollment->entity_type = Product::class;
        $enrollment->entity_id = $product->id;
        $enrollment->category_id = $product->category_id;
        $enrollment->gifted_because_of = $giftedBy->id;
        $enrollment->gift_source = Product::class;
        $enrollment->access_percent = 100;
        $enrollment->hash = EnrollmentHashGenerator::generate();
        $enrollment->support_expiration_date = Carbon::now()->addYear();
//        $enrollment->causes('enrollment.created', $enrollment);
        return $enrollment;
    }

    public static function haveAlreadyEnrolled(Product|ProductItem $entity, User $user): bool
    {
        return Enrollment::notRefunded()->forEntity($entity)->forUser($user)->exists();
    }

    public static function exists(int $userId, int $entityId, $entityType = Product::class): bool
    {
        return self::query()
            ->where('user_id', $userId)
            ->where('entity_type', $entityType)
            ->where('entity_id', $entityId)
            ->whereNull('refunded_at')
            ->count();
    }

    public static function findByUserAndProduct(int $user_id, int $product_id)
    {
        return Enrollment::query()
            ->where('user_id', $user_id)
            ->where('entity_type', Product::class)
            ->where('entity_id', $product_id)
            ->where('refunded_at', null)
            ->first();
    }

    public static function updateMainItemsCount($product)
    {
        $count = $product->items->whereNotIn('type', [ProductItemType::Chapter, ProductItemType::Heading])
            ->whereNotNull('published_at')
            ->count();

        Enrollment::where(['entity_id' => $product->id, 'entity_type' => Product::class])->update(['main_items_count' => $count]);
    }

    /*Functions*/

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

    public function deactivate($description): self
    {
        $payload = $this->payload ?? [];
        $payload['inactivation_description'] = $description;
        $this->payload = $payload;
        $this->is_active = false;
        return $this;
    }

    private function isGifted(): bool
    {
        return isset($this->payload['gifted_because_of']) ?? false;
    }

    public function activate(): self
    {
        $payload = $this->payload ?? [];
        $this->is_active = true;
        $payload['inactivation_description'] = '';
        $this->payload = $payload;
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
        $publishedItemsCount = $this->product->publishedItems->count();
        if ($publishedItemsCount == 0) {
            return 0;
        }

        return $this->completed_count / $this->product->publishedItems->count();
    }

    public function registerLicence(string $licence): Enrollment
    {
        $this->licence = $licence;
        return $this;
    }

    public function updateProgressPercent(): self
    {
        $enrollmentLogCount = EnrollmentLog::where('enrollment_id', $this->id)->count();
        $productItemCount = $this->product->items()->whereNotIn('type', [
            ProductItemType::Heading,
        ])->count();

        $this->attributes['progress_percent'] = PercentageCalculation::twoNumber($enrollmentLogCount, $productItemCount);

        return $this;
    }

    /*Accessors*/

    public function setGiftBecauseOfAttribute($value)
    {
        $payload = $this->attributes['payload'];

        $payload['gift_because_of'] = $value;

        $this->attributes['payload'] = $payload;
    }

    public function setGiftSourceAttribute($value)
    {
        $payload = $this->attributes['payload'];

        $payload['gift_source'] = $value;

        $this->attributes['payload'] = $payload;
    }

    public function getGiftedByProduct()
    {
        $gbo_enrollment = Enrollment::find($this->gifted_because_of);
        if (!$gbo_enrollment)
            return null;
        return $gbo_enrollment->product;
    }

    public function getRemainedAmountAttribute(): int
    {
        return $this->must_paid - $this->current_paid;
    }

//    public function getProgressPercentAttribute(): int
//    {
//        /*if ($this->published_items_count) {
//            if ($this->product->isCompleted()) {
//                $percent = ceil(($this->completed_count / $this->published_items_count) * 100);
//            } else {
//                $percent = ceil(($this->completed_count / $this->product->items()->count()) * 100);
//            }
//
//            if ($percent > 100)
//                return 100;
//        }
//
//        return $percent ?? 0;*/
//
//        return $this->attributes['progress_percent'];
//    }

    public function getPublishedItemsCountAttribute(): int
    {
        return $this->product->items()->where('type', ProductItemType::Video)->whereNotNull('published_at')->count();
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

    /*Relations*/

    public function scopeForUser($query, User $user)
    {
        return $query->where('user_id', $user->getKey());
    }

    public function scopeForEntity($query, Product|ProductItem $entity)
    {
        return $query->where('entity_id', $entity->getKey())->where('entity_type', (get_class($entity)));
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

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'entity_id', 'id');
    }

    public function entity(): BelongsTo
    {
        $entity = $this->type == EnrollmentType::Product ? Product::class : ProductItem::class;
        return $this->belongsTo($entity, 'entity_id', 'id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function affiliateAgent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'aff_id');
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }
}
