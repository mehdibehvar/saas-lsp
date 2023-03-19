<?php

namespace App\Modules\LMS\Enrollment\Entities;

use App\Modules\SalesFlow\Cart\Entities\Cart;
use Illuminate\Support\Carbon;
use App\Core\User\Entities\User;
use App\Core\General\Utilities\Lang;
use Illuminate\Database\Eloquent\Model;
use App\Core\General\Utilities\DateTime;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Enums\ProductItemType;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Modules\LMS\Enrollment\Enums\SubscriptionType;
use App\Core\General\Contracts\Entities\EntityMetadata;
use App\Core\General\Contracts\Entities\EntityHasMetadataTrait;
use App\Modules\LMS\Enrollment\Utilities\SubscriptionHashGenerator;
use App\Modules\LMS\Enrollment\Exceptions\Business\SubscriptionApplicationException;

/**
 * @property-read int id
 * @property-read int user_id
 * @property-read int|null company_id
 * @property-read int|null gifted_because_of
 * @property-read string hash
 * @property-read int product_id
 * @property-read int category_id
 * @property-read Carbon|null expiration_date
 * @property-read Carbon|null support_expiration_date
 * @property-read SubscriptionType type
 * @property-read PaymentType $payment_type
 * @property-read int main_price
 * @property-read int must_paid
 * @property-read int current_paid
 * @property-read bool is_active
 * @property-read string|null inactivation_description
 * @property-read int|null cart_id
 * @property-read int|null aff_id
 * @property-read int access_percent
 * @property-read string licence
 * @property int visited_count
 * @property int started_count
 * @property int completed_count
 * @property-read int main_items_count
 * @property string|null description
 * @property-read bool is_installment
 * @property-read Carbon refunded_at
 * @property-read Carbon settled_at
 * @property-read Carbon demoed_at
 * @property-read Carbon updated_at
 * @property-read Carbon created_at
 *
 * relations
 * @property-read Product product
 * @property-read PaymentPlan paymentPlan
 * @property-read Cart|null cart
 * @property-read User user
 * @property-read Collection|Subscription[] gifts
 * @property-read Collection|Invoice[] invoices
 *
 * accessor
 * @property-read int remained_amount
 */
class Subscription extends Model
{
    use EntityHasMetadataTrait;

    public $table = 'lms_subscriptions';

    protected $guarded = [];

    protected $attributes = [
        'visited_count' => 0,
        'started_count' => 0,
        'completed_count' => 0,
        'access_percent' => 0,
        'is_active' => true,
        'settled_at' => null,
        'expiration_date' => null
    ];

    protected $dates = [
        'expiration_date', 'support_expire_date', 'refunded_at', 'completed_at', 'demoed_at'
    ];

    protected $casts = [
        'type' => SubscriptionType::class,
//        'payment_type' => PaymentTypeCast::class,
        'is_active' => 'boolean',
    ];

    /**
     * In month
     */
    private const GIFT_SUBSCRIPTION_PERIOD = 1;

    public function metadata(): \App\Core\General\Contracts\Entities\EntityMetadata {
        return new EntityMetadata('Subscription', 'اشتراک');
	}

    public static function free(Product $product, User $user, $forceFree = false): Subscription
    {
        if (self::haveAlreadyEnrolled($product, $user)) {
            throw SubscriptionApplicationException::alreadyEnrolled();
        }

        if ($product->isNotFree() && !$forceFree) {
            throw SubscriptionApplicationException::productIsNotFree();
        }

        $enrollment = new self();
//        $enrollment->payment_type = PaymentType::ONETIME();
        $enrollment->is_installment = ($enrollment->payment_type instanceof Installment) ? 1 : 0;
        $enrollment->main_price = $product->price;
        $enrollment->must_paid = 0;
        $enrollment->current_paid = 0;
        $enrollment->user()->associate($user);
        $enrollment->product()->associate($product);
        $enrollment->category_id = $product->category_id;
        $enrollment->type = SubscriptionType::Free;
        $enrollment->access_percent = 100;
        $enrollment->hash = SubscriptionHashGenerator::generate();
        $enrollment->support_expiration_date = Carbon::now()->addYear();
//        $enrollment->causes('enrollment.created', $enrollment);
        return $enrollment;
    }

    public static function gift(Product $product, User $user, Subscription $giftedBy): Subscription
    {
        if (self::haveAlreadyEnrolled($product, $user)) {
            throw SubscriptionApplicationException::alreadyEnrolled();
        }

        $enrollment = new self;
        $enrollment->payment_type = PaymentType::ONETIME();
        $enrollment->is_installment = ($enrollment->payment_type instanceof Installment) ? 1 : 0;
        $enrollment->main_price = $product->price;
        $enrollment->must_paid = 0;
        $enrollment->current_paid = 0;
        $enrollment->user()->associate($user);
        $enrollment->product()->associate($product);
        $enrollment->category_id = $product->category_id;
        $enrollment->type = SubscriptionType::GIFT();
        $enrollment->gifted_because_of = $giftedBy->id;
        $enrollment->access_percent = 100;
        $enrollment->hash = EnrollmentHashGenerator::generate();
        $enrollment->support_expiration_date = Carbon::now()->addYear();
        $enrollment->causes('enrollment.created', $enrollment);
        return $enrollment;
    }

    public static function demo(Product $product, User $user): Subscription
    {
        if (self::haveAlreadyEnrolled($product, $user)) {
            throw SubscriptionApplicationException::alreadyEnrolled();
        }

        if (!$product->canBeDemoed()) {
            throw SubscriptionApplicationException::canNotBeDemoed();
        }

        $enrollment = new self;
        $enrollment->payment_type = PaymentType::ONETIME();
        $enrollment->is_installment = ($enrollment->payment_type instanceof Installment) ? 1 : 0;
        $enrollment->main_price = $product->price;
        $enrollment->must_paid = $product->price;
        $enrollment->current_paid = 0;
        $enrollment->user()->associate($user);
        $enrollment->product()->associate($product);
        $enrollment->category_id = $product->category_id;
        $enrollment->type = SubscriptionType::Demo;
        $enrollment->access_percent = 10;
        $enrollment->hash = EnrollmentHashGenerator::generate();
        $enrollment->demoed_at = Carbon::now();
        $enrollment->support_expiration_date = Carbon::now()->addYear();
        $enrollment->causes('enrollment.created', $enrollment);
        return $enrollment;
    }

    public static function paid(Cart $cart): Subscription
    {
        if (self::haveAlreadyEnrolled($cart->product, $cart->user)) {
            throw SubscriptionApplicationException::alreadyEnrolled();
        }
        $enrollment = new self;
        $enrollment->payment_type = $cart->payment_type;
        $enrollment->is_installment = ($enrollment->payment_type instanceof Installment) ? 1 : 0;
        $enrollment->paymentPlan()->associate($cart->paymentPlan);
        $enrollment->campaign()->associate($cart->campaign);
        $enrollment->main_price = $cart->main_price;
        $enrollment->must_paid = $cart->must_paid;
        $enrollment->current_paid = $cart->current_payment;
        $enrollment->cart()->associate($cart);
        $enrollment->user()->associate($cart->user);
        $enrollment->product()->associate($cart->product);
        $enrollment->category_id = $cart->product->category_id;
        $enrollment->type = ($cart->current_payment === 0 ? SubscriptionType::Free : SubscriptionType::Paid);
        $enrollment->hash = EnrollmentHashGenerator::generate();
        $enrollment->support_expiration_date = Carbon::now()->addYear();
        $enrollment->causes('enrollment.created', $enrollment);
        return $enrollment;
    }

    public static function haveAlreadyEnrolled(Product $product, User $user): bool
    {
        return Subscription::notRefunded()->forProduct($product)->forUser($user)->exists();
    }

    public static function exists(int $userId, int $productId): bool
    {
        return self::where(['user_id' => $userId])->where(['product_id' => $productId])->whereNull('refunded_at')->count();
    }

    public static function findByUserAndProduct(int $user_id, int $product_id)
    {
        return Subscription::query()
            ->where('user_id', $user_id)
            ->where('product_id', $product_id)
            ->where('refunded_at', null)
            ->first();
    }

    public static function updateMainItemsCount($product)
    {
        $count = $product->items->whereNotIn('type', [ProductItemType::Chapter, ProductItemType::Heading])
            ->whereNotNull('published_at')
            ->count();

        Subscription::where(['product_id' => $product->id])->update(['main_items_count' => $count]);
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

    public function presenter(): ViewPresenter
    {
        return new ViewPresenter($this);
    }

    public function deactivate($description): self
    {
        $this->inactivation_description = $description;
        $this->is_active = false;
        return $this;
    }

    private function isGifted(): bool
    {
        return !is_null($this->gifted_because_of);
    }

    public function activate(): self
    {
        $this->is_active = true;
        $this->inactivation_description = null;
        return $this;
    }

    public function refund(Carbon $date): Subscription
    {
        $this->refunded_at = $date;
        $description = "انصرافی " . $this->isGifted() ? '(هدیه)' : '';
        $this->deactivate($description);
        $this->causes('enrollment.refunded', $this);
        return $this;
    }

    public function convertDemoToPaid(Cart $cart): self
    {
        if ($this->type != SubscriptionType::Demo) {
            throw SubscriptionApplicationException::onlyDemoEnrollmentsCanBeConvertedToPaid();
        }
        if ($cart->product->isNot($this->product)) {
            throw SubscriptionApplicationException::productAreNotMatch();
        }

        $this->support_expiration_date = Carbon::now()->addYear();
        $this->type = SubscriptionType::Paid;
        $this->paymentPlan()->associate($cart->paymentPlan);
        $this->campaign()->associate($cart->campaign);
        $this->payment_type = $cart->payment_type;
        $this->main_price = $cart->main_price;
        $this->must_paid = $cart->must_paid;
        $this->current_paid = $cart->current_payment;
        $this->cart()->associate($cart);
//        $this->causes('enrollment.converted', $this);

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

    public function registerLicence(string $licence): Subscription
    {
        $this->licence = $licence;
        return $this;
    }

    /*Accessors*/

    public function getGiftedByProduct()
    {
        $gbo_enrollment = Subscription::find($this->gifted_because_of);
        if (!$gbo_enrollment)
            return null;
        return $gbo_enrollment->product;
    }

    public function getRemainedAmountAttribute(): int
    {
        return $this->must_paid - $this->current_paid;
    }

    public function getProgressPercentAttribute(): int
    {
        if ($this->published_items_count) {
            if ($this->product->isCompleted()) {
                $percent = ceil(($this->completed_count / $this->published_items_count) * 100);
            } else {
                $percent = ceil(($this->completed_count / $this->product->items()->count()) * 100);
            }
        }

        if ($percent > 100)
            return 100;

        return $percent ?? 0;
    }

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

    public function getCurrentPaidInPersianAttribute(): string
    {
        return Lang::toPersianPrice($this->attributes['current_paid']);
    }

    public function getCreatedAtInPersianAttribute(): string
    {
        return DateTime::toJalaliWithPersianNumber($this->attributes['created_at']);
    }

    /*Relations*/
    public function scopeNonDemo($query)
    {
        return $query->where('type', '!=', SubscriptionType::Demo);
    }

    public function scopeDemo($query)
    {
        return $query->where('type', '=', SubscriptionType::Demo);
    }

    public function scopeForUser($query, User $user)
    {
        return $query->where('user_id', $user->getKey());
    }

    public function scopeForProduct($query, Product $product)
    {
        return $query->where('product_id', $product->getKey());
    }

    public function scopeNotRefunded($query)
    {
        return $query->whereNull('refunded_at');
    }

    public function gifts(): HasMany
    {
        return $this->hasMany(Subscription::class, 'gifted_because_of');
    }

    public function paymentPlan(): BelongsTo
    {
        return $this->belongsTo(PaymentPlan::class, 'payment_plan_id');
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
        return $this->belongsTo(Product::class, 'product_id');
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
