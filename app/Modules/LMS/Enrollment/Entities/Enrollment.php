<?php

namespace App\Modules\LMS\Enrollment\Entities;

use App\Core\User\Entities\User;
use App\Modules\LMS\Enrollment\Enums\EnrollmentType;
use App\Modules\LMS\Product\Enums\ProductItemType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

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
 * @property-read EnrollmentType type
 * @property-read \App\Modules\LMS\Entities\Enrollment\PaymentType $payment_type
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
 * @property-read \App\Modules\LMS\Entities\Enrollment\PaymentPlan paymentPlan
 * @property-read \App\Modules\LMS\Entities\Enrollment\Cart|null cart
 * @property-read User user
 * @property-read \App\Modules\LMS\Entities\Enrollment\Collection|Enrollment[] gifts
 * @property-read \App\Modules\LMS\Entities\Enrollment\Collection|\App\Modules\LMS\Entities\Enrollment\Invoice invoices
 *
 * accessor
 * @property-read int remained_amount
 */
class Enrollment extends Model
{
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
        'type' => EnrollmentType::class,
        'payment_type' => PaymentTypeCast::class,
        'is_active' => 'boolean',
    ];

    /**
     * In month
     */
    private const GIFT_SUBSCRIPTION_PERIOD = 1;

    public static function free(Product $product, User $user, $forceFree = false): Enrollment
    {
        if (self::haveAlreadyEnrolled($product, $user)) {
            throw EnrollmentApplicationException::alreadyEnrolled();
        }

        if ($product->isNotFree() && !$forceFree) {
            throw EnrollmentApplicationException::productIsNotFree();
        }

        $enrollment = new self();
        $enrollment->payment_type = \App\Modules\LMS\Entities\Enrollment\PaymentType::ONETIME();
        $enrollment->is_installment = ($enrollment->payment_type instanceof \App\Modules\LMS\Entities\Enrollment\Installment) ? 1 : 0;
        $enrollment->main_price = $product->price;
        $enrollment->must_paid = 0;
        $enrollment->current_paid = 0;
        $enrollment->user()->associate($user);
        $enrollment->product()->associate($product);
        $enrollment->category_id = $product->category_id;
        $enrollment->type = EnrollmentType::Free;
        $enrollment->access_percent = 100;
        $enrollment->hash = \App\Modules\LMS\Entities\Enrollment\EnrollmentHashGenerator::generate();
        $enrollment->support_expiration_date = Carbon::now()->addYear();
//        $enrollment->causes('enrollment.created', $enrollment);
        return $enrollment;
    }

    public static function gift(Product $product, User $user, Enrollment $giftedBy): Enrollment
    {
        if (self::haveAlreadyEnrolled($product, $user))
            throw \App\Modules\LMS\Entities\Enrollment\EnrollmentException::alreadyEnrolled();

        $enrollment = new self;
        $enrollment->payment_type = \App\Modules\LMS\Entities\Enrollment\PaymentType::ONETIME();
        $enrollment->is_installment = ($enrollment->payment_type instanceof \App\Modules\LMS\Entities\Enrollment\Installment) ? 1 : 0;
        $enrollment->main_price = $product->price;
        $enrollment->must_paid = 0;
        $enrollment->current_paid = 0;
        $enrollment->user()->associate($user);
        $enrollment->product()->associate($product);
        $enrollment->category_id = $product->category_id;
        $enrollment->type = EnrollmentType::GIFT();
        $enrollment->gifted_because_of = $giftedBy->id;
        $enrollment->access_percent = 100;
        $enrollment->hash = \App\Modules\LMS\Entities\Enrollment\EnrollmentHashGenerator::generate();
        $enrollment->support_expiration_date = Carbon::now()->addYear();
        $enrollment->causes('enrollment.created', $enrollment);
        return $enrollment;
    }

    public static function demo(Product $product, User $user): Enrollment
    {
        if (self::haveAlreadyEnrolled($product, $user))
            throw \App\Modules\LMS\Entities\Enrollment\EnrollmentException::alreadyEnrolled();

        if (!$product->canBeDemoed())
            throw new \App\Modules\LMS\Entities\Enrollment\EnrollmentException("امکان ثبت نام دمو در این محصول وجود ندارد");

        $enrollment = new self;
        $enrollment->payment_type = \App\Modules\LMS\Entities\Enrollment\PaymentType::ONETIME();
        $enrollment->is_installment = ($enrollment->payment_type instanceof \App\Modules\LMS\Entities\Enrollment\Installment) ? 1 : 0;
        $enrollment->main_price = $product->price;
        $enrollment->must_paid = $product->price;
        $enrollment->current_paid = 0;
        $enrollment->user()->associate($user);
        $enrollment->product()->associate($product);
        $enrollment->category_id = $product->category_id;
        $enrollment->type = EnrollmentType::DEMO();
        $enrollment->access_percent = 10;
        $enrollment->hash = \App\Modules\LMS\Entities\Enrollment\EnrollmentHashGenerator::generate();
        $enrollment->demoed_at = Carbon::now();
        $enrollment->support_expiration_date = Carbon::now()->addYear();
        $enrollment->causes('enrollment.created', $enrollment);
        return $enrollment;
    }

    public static function paid(\App\Modules\LMS\Entities\Enrollment\Cart $cart): Enrollment
    {
        if (self::haveAlreadyEnrolled($cart->product, $cart->user)) {
            throw \App\Modules\LMS\Entities\Enrollment\EnrollmentException::alreadyEnrolled();
        }
        $enrollment = new self;
        $enrollment->payment_type = $cart->payment_type;
        $enrollment->is_installment = ($enrollment->payment_type instanceof \App\Modules\LMS\Entities\Enrollment\Installment) ? 1 : 0;
        $enrollment->paymentPlan()->associate($cart->paymentPlan);
        $enrollment->campaign()->associate($cart->campaign);
        $enrollment->main_price = $cart->main_price;
        $enrollment->must_paid = $cart->must_paid;
        $enrollment->current_paid = $cart->current_payment;
        $enrollment->cart()->associate($cart);
        $enrollment->user()->associate($cart->user);
        $enrollment->product()->associate($cart->product);
        $enrollment->category_id = $cart->product->category_id;
        $enrollment->type = ($cart->current_payment === 0 ? EnrollmentType::FREE() : EnrollmentType::PAID());
        $enrollment->hash = \App\Modules\LMS\Entities\Enrollment\EnrollmentHashGenerator::generate();
        $enrollment->support_expiration_date = Carbon::now()->addYear();
        $enrollment->causes('enrollment.created', $enrollment);
        return $enrollment;
    }

    public static function haveAlreadyEnrolled(Product $product, User $user): bool
    {
        return Enrollment::notRefunded()->forProduct($product)->forUser($user)->exists();
    }

    public static function exists(int $userId, int $productId): bool
    {
        return self::where(['user_id' => $userId])->where(['product_id' => $productId])->whereNull('refunded_at')->count();
    }

    public static function findByUserAndProduct(int $user_id, int $product_id)
    {
        return Enrollment::query()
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

        Enrollment::where(['product_id' => $product->id])->update(['main_items_count' => $count]);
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

    public function presenter(): \App\Modules\LMS\Entities\Enrollment\ViewPresenter
    {
        return new \App\Modules\LMS\Entities\Enrollment\ViewPresenter($this);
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

    public function refund(Carbon $date): Enrollment
    {
        $this->refunded_at = $date;
        $description = "انصرافی " . $this->isGifted() ? '(هدیه)' : '';
        $this->deactivate($description);
        $this->causes('enrollment.refunded', $this);
        return $this;
    }

    public function convertDemoToPaid(\App\Modules\LMS\Entities\Enrollment\Cart $cart): self
    {
        if ($this->type->isNot(EnrollmentType::DEMO())) {
            throw new \App\Modules\LMS\Entities\Enrollment\BusinessRuleException("only demo enrollments can be converted to paid");
        }
        if ($cart->product->isNot($this->product)) {
            throw new \App\Modules\LMS\Entities\Enrollment\BusinessRuleException("products aren't matched.");
        }
        $this->support_expiration_date = Carbon::now()->addYear();
        $this->type = EnrollmentType::PAID();
        $this->paymentPlan()->associate($cart->paymentPlan);
        $this->campaign()->associate($cart->campaign);
        $this->payment_type = $cart->payment_type;
        $this->main_price = $cart->main_price;
        $this->must_paid = $cart->must_paid;
        $this->current_paid = $cart->current_payment;
        $this->cart()->associate($cart);
        $this->causes('enrollment.converted', $this);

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
        return $this->payment_type instanceof \App\Modules\LMS\Entities\Enrollment\Onetime;
    }

    public function isInstallment(): bool
    {
        return $this->payment_type instanceof \App\Modules\LMS\Entities\Enrollment\Installment;
    }

    public function updateLogCounts()
    {
        // ProductItem::where('item_id')->...
    }

    public function progressPercent()
    {
        return $this->completed_count / $this->product->publishedItems->count();
    }

    public function registerLicence(string $licence): Enrollment
    {
        $this->licence = $licence;
        return $this;
    }

    /*Accessors*/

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
        return $this->product->items()->where('type', ProductItemType::VIDEO())->whereNotNull('published_at')->count();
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

    /*Relations*/
    public function scopeNonDemo($query)
    {
        return $query->where('type', '!=', EnrollmentType::Demo);
    }

    public function scopeDemo($query)
    {
        return $query->where('type', '=', EnrollmentType::Demo);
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
        return $this->hasMany(Enrollment::class, 'gifted_because_of');
    }

    public function paymentPlan(): BelongsTo
    {
        return $this->belongsTo(\App\Modules\LMS\Entities\Enrollment\PaymentPlan::class, 'payment_plan_id');
    }

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(\App\Modules\LMS\Entities\Enrollment\Campaign::class, 'campaign_id');
    }

    public function utm_log()
    {
        return $this->hasOne(\App\Modules\LMS\Entities\Enrollment\UtmLog::class, 'entity_id')->where('entity', 'enrollment');
    }

    public function cart(): BelongsTo
    {
        return $this->belongsTo(\App\Modules\LMS\Entities\Enrollment\Cart::class, 'cart_id');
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
        return $this->hasMany(\App\Modules\LMS\Entities\Enrollment\Invoice::class);
    }
}
