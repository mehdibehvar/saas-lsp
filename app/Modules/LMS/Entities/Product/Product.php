<?php

namespace App\Modules\Product\Models\Product;

use App\Core\Model;
use App\Modules\Assessment\Certification\Model\Assessment;
use App\Modules\Gamification\Models\Giftable;
use App\Modules\Product\Exceptions\CouldNotAddProduct;
use App\Modules\Product\Exceptions\CouldNotRemoveProduct;
use App\Modules\Product\Models\Category\Taxonomy;
use App\Modules\Product\Models\Category\Term;
use App\Modules\Enrollment\Enrollment;
use App\Modules\Product\Requests\ProductInfo;
use App\Modules\Sale\PaymentPlan\Models\PaymentPlan;
use App\Modules\Support\Models\Mentor;
use App\Modules\User\User;
use App\Services\Date\DateConverter;
use App\Services\User\AuthService;
use App\Utilities\Validation;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/**
 * @property int id
 * @property ProductType type
 * @property string slug
 * @property string title
 * @property string product_spot_id
 * @property string product_kavimo_id
 * @property Carbon starts_at
 * @property Carbon sale_starts_at
 * @property ProductAccessType access_type
 * @property int category_id
 * @property array pre_reqs
 * @property array tags
 * @property array gift_products
 * @property int teacher_id
 * @property int teacher_share
 * @property int teacher2_id
 * @property int teacher2_share
 * @property int teacher3_id
 * @property int teacher3_share
 * @property int price
 * @property int max_discount_percent
 * @property ProductStatus status
 * @property int demo_items
 * @property string banner_url
 * @property string catalogue_url
 * @property int is_on_sale
 * @property array interviewer_ids
 * @property int requires_crm
 * @property Carbon created_at
 * @property Carbon updated_at
 *
 * // accessor
 * @property string landing_url
 * @property int is_protected
 * @property string url
 * @property string mentors
 * @property string interviewers
 */
class Product extends Model implements Giftable
{
    protected $casts = [
        'pre_reqs' => 'array',
        'status' => ProductStatus::class,
        'type' => ProductType::class,
        'access_type' => ProductAccessType::class,
        'tags' => 'array',
        'interviewer_ids' => 'array',
        'gift_products' => 'array'
    ];
    protected $dates = ['starts_at','sale_starts_at'];
    protected $guarded = ['id'];
    protected $connection = 'default';

    public function category(): HasOneThrough
    {
        return $this->hasOneThrough(Term::class, Taxonomy::class, 'term_id', 'term_id', 'category_id', 'term_id');
    }

    public function assessment(): HasOne
    {
        return $this->hasOne(Assessment::class, 'product_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(ProductItem::class);
    }

    public function first_item($type = null)
    {
        if (is_null($type))
            $type = ProductItemType::VIDEO();
        return $this->items->where('type', $type)->sortBy('order')->first();
    }

    public function publishedItems(): HasMany
    {
        return $this->items()->whereNotNull('published_at');
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function teacher2(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher2_id');
    }

    public function teacher3(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher3_id');
    }

    public function getMentorsAttribute()
    {
        return Mentor::where('product_id', $this->id)->get();
    }

    public function getInterviewersAttribute()
    {
        return User::whereIn('ID',$this->interviewer_ids)->get();
    }


    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public static function getOnSaleProducts($type = 'all')
    {
        $products = Product::where('is_on_sale', 1);
        if (!in_array($type, [null, 'all']))
            $products = $products->where('type', $type);
        return $products->get();
    }

    public static function getIncommingWebinar($hours = 48)
    {
        return Product::where('type', ProductType::WEBINAR())->where('is_on_sale', 1)
            ->where('starts_at', '<', Carbon::now()->addHours($hours))
            ->where('starts_at', '>', Carbon::now()->subHours(2))
            ->first();
    }


    public function getTeacherIdsAttribute(): array
    {
        $ids = [];
        if ($this->teacher_id)
            $ids[] = $this->teacher_id;
        if ($this->teacher2_id)
            $ids[] = $this->teacher2_id;
        if ($this->teacher3_id)
            $ids[] = $this->teacher3_id;
        return $ids;
    }

    public function getBannerAttribute(): string
    {
        if (Validation::is_valid_url($this->banner_url)) {
            return $this->banner_url;
        } else {
            return ASSETS_URL . 'pics/video-sample-cover-3.png';
        }
    }

    public function getChaptersAttribute(): Collection
    {
        $items = $this->items->sortBy('order')->groupBy('parent_id');
        if ($items->count() == 0) {
            return $items;
        }
        $items["roots"] = $items[""];
        unset($items[""]);
        return $items;
    }

    public function getSubscribersCountAttribute(): int
    {
        return 0;
    }


    public function getBadgeAttribute(): string
    {
        $badges = [
            ProductStatus::DRAFT()->key() => '<span class="row-status text-secondary">در حال آماده سازی</span>',
            ProductStatus::PRESALE()->key() => '<span class="row-status text-info">پیش ثبت نام</span>',
            ProductStatus::IN_PROGRESS()->key() => '<span class="row-status text-warning">در حال برگزاری</span>',
            ProductStatus::COMPLETED()->key() => '<span class="row-status text-success">تکمیل شده</span>',
            ProductStatus::ARCHIVED()->key() => '<span class="row-status text-danger">آرشیو شده</span>',
        ];
        return $badges[$this->status->key()];
    }

    public function scopeCourses($query)
    {
        return $query->whereIn('type', [ProductType::EXPERT_COURSE(), ProductType::MINI_COURSE(), ProductType::WEBINAR(), ProductType::WEBINAR(), ProductType::CHANNEL()]);
    }

    public function items_count(string $item_type)
    {
        // TODO: cache results
        $product_item_types = $this->items->groupBy(function ($item, $key) {
            return $item->type->key();
        })->map(function ($item, $key) {
            return count($item);
        })->toArray();
        return array_key_exists($item_type, $product_item_types) ? $product_item_types[$item_type] : 0;
    }

    public function getPersianStartsAtAttribute(): string
    {
        return verta($this->starts_at)->format('Y-m-d');
    }

    public function getBannerFileNameAttribute(): string
    {
        return $this->banner_url ? basename($this->banner_url) : '';
    }

    public function getCatalogueFileNameAttribute(): string
    {
        return $this->catalogue_url ? basename($this->catalogue_url) : '';
    }

    public function getUriAttribute(): string
    {
        return "/app/product/{$this->slug}";
    }

    public function getUrlAttribute(): string
    {
        return site_url($this->uri);
    }

    public function getEditorUrlAttribute(): string
    {
        return site_url("/app/product-editor/{$this->slug}");
    }

    public function getLandingUrlAttribute(): string
    {
        return site_url("course/{$this->slug}");
    }

    public function getShortUrlAttribute(): string
    {
        return site_url("p/$this->id");
    }

    public function getTitleEnAttribute(): string
    {
        return strtolower(str_replace('-', ' ', $this->slug));
    }

    public function getTitleShortAttribute(): string
    {
        return strtok($this->title, '(');
    }

    public function getCountEnrollmentsAttribute(): int
    {
        return Enrollment::where('product_id', $this->id)->whereNull('refunded_at')->count();
    }

    public function getIsProtectedAttribute(): bool
    {
        return !empty($this->attributes['product_spot_id']);
    }

    public function getIconTagSmallAttribute(): string
    {
        return "<i class='fs-7 " . ($this->category->meta('icon_class') ?? 'fa fa-graduation-cap') . "' style='color:" . ($this->category->meta('light_color') ?? '#cccccc') . "'></i>";
    }

    public function getIconTagAttribute(): string
    {
        return "<i class='fs-5 " . ($this->category->meta('icon_class') ?? 'fa fa-graduation-cap') . "' style='color:" . ($this->category->meta('light_color') ?? '#cccccc') . "'></i>";
    }

    public function getIconTagLargeAttribute(): string
    {
        return "<i class='fs-3 " . ($this->category->meta('icon_class') ?? 'fa fa-graduation-cap') . "' style='color:" . ($this->category->meta('light_color') ?? '#cccccc') . "'></i>";
    }

    public function remove()
    {
        if ($this->enrollments->count() > 0) {
            throw CouldNotRemoveProduct::causeOf("این محصول به دلیل داشتن اشتراک های فعال، قابل حذف نمی باشد");
        }
        $this->delete();
    }

    public function isPurchasable(): bool
    {
        return $this->status->isNot(ProductStatus::DRAFT());
    }

    public function isCompleted(): bool
    {
        return $this->status->is(ProductStatus::COMPLETED()) || $this->status->is(ProductStatus::ARCHIVED());
    }

    public function scopeNotDraft(Builder $builder): Builder
    {
        return $builder->where('status', '!=', ProductStatus::DRAFT());
    }

    public function isOnSale(): bool
    {
        return intval($this->attributes['is_on_sale']) > 0;
    }

    public function paymentPlans(): HasMany
    {
        return $this->hasMany(PaymentPlan::class, 'product_id');
    }

    public function privatePaymentPlans()
    {
        return $this->paymentPlans->where('is_global', 0);
    }

    public function paymentPlanWithMaxDiscount()
    {
        return $this->paymentPlans->where('is_global', 1)->where('installment_count', 1)->sortBy('price_distance')->first();
    }

    public function activePaymentPlanWithMaxDiscount()
    {
        $plan = $this->paymentPlans->where('is_global', 1)->where('installment_count', 1)->sortBy('price_distance')->first();
        return $plan->disabled ? null : $plan;
    }

    public function hasInstallmentPlan()
    {
        return $this->paymentPlans->where('installment_count', '>', 1)->count();
    }

    public static function forge(ProductInfo $product_info): Product
    {
        $existProduct = self::query()->where('slug', $product_info->get_slug())->first();
        if ($existProduct) {
            throw CouldNotAddProduct::causeOfSlugIsNotUnique();
        }
        $product = new Product([
            'type' => ProductType::from_string($product_info->get_product_type()),
            'title' => $product_info->get_title(),
            'slug' => $product_info->get_slug(),
            'starts_at' => $product_info->get_starts_at(),
            'sale_starts_at' => $product_info->get_sale_starts_at(),
            'access_type' => ProductAccessType::from_string($product_info->get_access_type()),
            'category_id' => $product_info->get_category_id(),
            'pre_reqs' => $product_info->get_pre_reqs(),
            'tags' => $product_info->get_tags(),
            'gift_products' => $product_info->get_gift_products(),
            'estimated_time' => $product_info->get_estimated_time(),
            'teacher_id' => $product_info->get_teacher_id(),
            'teacher_share' => $product_info->get_teacher_share(),
            'teacher2_id' => $product_info->get_teacher2_id(),
            'teacher2_share' => $product_info->get_teacher2_share(),
            'teacher3_id' => $product_info->get_teacher3_id(),
            'teacher3_share' => $product_info->get_teacher3_share(),
            'price' => $product_info->get_price(),
            'banner_file' => $product_info->get_banner_file(),
            'catalogue_file' => $product_info->get_catalogue_file(),
            'status' => ProductStatus::from_string($product_info->get_status()),
            'prepayment' => $product_info->get_prepayment(),
            'installment_count' => $product_info->get_installment_count(),
            'demo_items' => $product_info->get_demo_items(),
            'created_by' => AuthService::user()->ID,
            'is_on_sale' => $product_info->get_is_on_sale(),
            'interviewer_ids' => $product_info->get_interviewer_ids(),
            'requires_crm' => $product_info->get_requires_crm(),
        ]);
        $product->causes('product.created', [
            'product' => $product,
            'is_protected' => $product_info->get_is_protected()
        ]);
        return $product;
    }

    public function isFree(): bool
    {
        return $this->price == 0;
    }

    public function isNotFree(): bool
    {
        return !$this->isFree();
    }

    public function canBeDemoed(): bool
    {
        return $this->demo_items > 0;
    }

    public function cantBeDemoed(): bool
    {
        return !$this->canBeDemoed();
    }

    public function lastItemOrderPosition()
    {
        $lastItemByOrderPosition = $this->items()->orderBy('order', 'desc')->first();
        return $lastItemByOrderPosition ? $lastItemByOrderPosition->order : 0;
    }

    public function hasNonChapterPublishedItems(): bool
    {
        return $this->items()->nonChapter()->published()->get()->count() > 0;
    }

    public function organized_chapters()
    {
        $all_items = $this->items->where('deleted_at', null)->sortBy('order');
        $chaper_items = $all_items->whereIn('type', [ProductItemType::CHAPTER(), ProductItemType::HEADING()]);
        $organized_chapters = [];
        foreach ($chaper_items as $chapter)
            $organized_chapters[$chapter->id] = $chapter;
        foreach ($organized_chapters as $chapter) {
            $chapter_children = [];
            foreach ($all_items as $item) {
                if ($item->parent_id == $chapter->id)
                    $chapter_children[] = $item;
            }
            $chapter->children = $chapter_children;
        }
        return $organized_chapters;
    }

    public function isStarted():bool
    {
        $today = Carbon::now();
        return $today->gte($this->starts_at);
    }

    public function isAvailableForEnrollment(Enrollment $enrollment):bool
    {
        if(empty($this->sale_starts_at) || $this->isStarted())
        {
            return true;
        }
        if($enrollment->created_at->gte($this->sale_starts_at) && $enrollment->created_at->lt($this->starts_at))
        {
            return false;
        }
        return true;
    }

    public function assignTo(User $user): int
    {
        $existedEnrollment = Enrollment::exists($user->id, $this->id);
        if($existedEnrollment){
            return $this->id;
        }
        Enrollment::free($this, $user, true)->save();

        return $this->id;
    }
}